<?php

declare(strict_types=1);

use App\Models\Announcement;
use App\Models\PrayerTiming;
use App\Support\PrayerSchedule;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);
$request = Illuminate\Http\Request::capture();

$app->instance('request', $request);
$kernel->bootstrap();

URL::forceRootUrl($request->getSchemeAndHttpHost());
URL::forceScheme($request->getScheme());

$appUrlHost = parse_url((string) config('app.url'), PHP_URL_HOST);
$assetBaseUrl = $appUrlHost
    ? $request->getScheme() . '://' . $appUrlHost
    : rtrim((string) config('app.url'), '/');

config([
    'app.asset_url' => rtrim($assetBaseUrl, '/'),
]);

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

$locale = $_SESSION['locale'] ?? config('app.locale', 'fi');

if (! in_array($locale, ['fi', 'en'], true)) {
    $locale = 'fi';
}

app()->setLocale($locale);

$prayerNow = static fn(): Carbon => now('Europe/Helsinki');

$resolveActiveTiming = static function () use ($prayerNow): ?PrayerTiming {
    return PrayerTiming::query()->whereDate('date', $prayerNow()->toDateString())->first()
        ?? PrayerTiming::query()->upcoming()->first();
};

$resolveNextTiming = static function (?PrayerTiming $timing): ?PrayerTiming {
    if (! $timing?->date) {
        return null;
    }

    return PrayerTiming::query()
        ->whereDate('date', '>', $timing->date->toDateString())
        ->orderBy('date')
        ->first();
};

// The rows come from App\Support\PrayerSchedule so this standalone entry
// point and the ordinary controller cannot drift — they already had.
$shouldShowJumuah = static fn(?PrayerTiming $timing): bool => PrayerSchedule::showsJumuah($timing);

$mapPrayers = static fn(?PrayerTiming $timing) => PrayerSchedule::rows($timing);

try {
    $todayTiming = $resolveActiveTiming();
    $nextTiming = $resolveNextTiming($todayTiming);
    $liveAnnouncements = Announcement::query()->published()->latest('publish_date')->take(3)->get();
} catch (Throwable) {
    $todayTiming = null;
    $nextTiming = null;
    $liveAnnouncements = collect();
}

$prayers = $mapPrayers($todayTiming);
$nextPrayers = $mapPrayers($nextTiming);
$showJumuah = $shouldShowJumuah($todayTiming);
$standaloneLive = true;
$viteAssets = [
    'css' => null,
    'js' => null,
];

$manifestPath = __DIR__ . '/../public/build/manifest.json';

if (is_file($manifestPath)) {
    $manifest = json_decode((string) file_get_contents($manifestPath), true);

    if (is_array($manifest)) {
        $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
        $jsFile = $manifest['resources/js/app.js']['file'] ?? null;

        $viteAssets = [
            'css' => $cssFile ? rtrim($assetBaseUrl, '/') . '/build/' . ltrim($cssFile, '/') : null,
            'js' => $jsFile ? rtrim($assetBaseUrl, '/') . '/build/' . ltrim($jsFile, '/') : null,
        ];
    }
}

http_response_code(200);
header('Content-Type: text/html; charset=UTF-8');

echo view('prayer-live-tv', compact(
    'todayTiming',
    'prayers',
    'showJumuah',
    'nextTiming',
    'nextPrayers',
    'liveAnnouncements',
    'standaloneLive',
    'viteAssets'
))->render();
