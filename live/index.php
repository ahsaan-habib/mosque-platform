<?php

declare(strict_types=1);

use App\Models\Announcement;
use App\Models\PrayerTiming;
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

$shouldShowJumuah = static function (?PrayerTiming $timing): bool {
    return (bool) ($timing?->date?->isFriday() && filled($timing?->jumuah));
};

$normalizePrayerTime = static function (?string $time): ?string {
    if (! filled($time)) {
        return null;
    }

    $time = trim($time);

    if (preg_match('/^\d{2}:\d{2}$/', $time)) {
        return $time . ':00';
    }

    return $time;
};

$mapPrayers = static function (?PrayerTiming $timing) use ($shouldShowJumuah, $normalizePrayerTime) {
    if (! $timing) {
        return collect();
    }

    $showJumuah = $shouldShowJumuah($timing);
    $dhuhrLabel = $showJumuah ? __('ui.prayer.jumuah') : __('ui.prayer.dhuhr');
    $dhuhrTime = $showJumuah
        ? $normalizePrayerTime($timing->jumuah)
        : $normalizePrayerTime($timing->dhuhr);

    return collect([
        ['name' => __('ui.prayer.fajr'), 'time' => $normalizePrayerTime($timing->fajr)],
        ['name' => __('ui.prayer.sunrise'), 'time' => $normalizePrayerTime($timing->sunrise)],
        ['name' => $dhuhrLabel, 'time' => $dhuhrTime],
        ['name' => __('ui.prayer.asr'), 'time' => $normalizePrayerTime($timing->asr)],
        ['name' => __('ui.prayer.maghrib'), 'time' => $normalizePrayerTime($timing->maghrib)],
        ['name' => __('ui.prayer.isha'), 'time' => $normalizePrayerTime($timing->isha)],
    ]);
};

try {
    $todayTiming = $resolveActiveTiming();
    $nextTiming = $resolveNextTiming($todayTiming);
    $latestAnnouncement = Announcement::query()->published()->latest('publish_date')->first();
} catch (Throwable) {
    $todayTiming = null;
    $nextTiming = null;
    $latestAnnouncement = null;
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
    'latestAnnouncement',
    'standaloneLive',
    'viteAssets'
))->render();
