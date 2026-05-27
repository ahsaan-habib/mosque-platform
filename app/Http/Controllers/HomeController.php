<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\GalleryPhoto;
use App\Models\Notice;
use App\Models\Page;
use App\Models\PrayerPosterTemplate;
use App\Models\PrayerTiming;
use App\Support\PrayerPosterBuilder;
use Illuminate\Support\Carbon;
use Throwable;

class HomeController extends Controller
{
    protected const PRAYER_TIMEZONE = 'Europe/Helsinki';

    public function index()
    {
        try {
            $page = Page::query()->where('is_home', true)->orWhere('slug', 'home')->first();
            $notices = Notice::query()->published()->latest('publish_date')->take(3)->get();
            $announcements = Announcement::query()->published()->latest('publish_date')->take(3)->get();
            $events = Event::query()->upcoming()->take(3)->get();
            $gallery = GalleryPhoto::query()->visible()->take(6)->get();
            $todayTiming = $this->resolveActiveTiming();
            $nextTiming = $this->resolveNextTiming($todayTiming);
            [$posterSlides, $activePosterIndex] = $this->resolvePosterSlides();
        } catch (Throwable) {
            $page = null;
            $notices = collect();
            $announcements = collect();
            $events = collect();
            $gallery = collect();
            $todayTiming = null;
            $nextTiming = null;
            $posterSlides = collect();
            $activePosterIndex = 0;
        }

        $prayers = $this->mapPrayers($todayTiming);
        $nextPrayers = $this->mapPrayers($nextTiming);

        $showJumuah = $this->shouldShowJumuah($todayTiming);

        return view('home', compact('page', 'notices', 'announcements', 'events', 'gallery', 'todayTiming', 'prayers', 'showJumuah', 'nextTiming', 'nextPrayers', 'posterSlides', 'activePosterIndex'));
    }

    public function donate()
    {
        return view('donate');
    }

    public function livePrayer()
    {
        try {
            $todayTiming = $this->resolveActiveTiming();
            $nextTiming = $this->resolveNextTiming($todayTiming);
            $latestAnnouncement = Announcement::query()->published()->latest('publish_date')->first();
        } catch (Throwable) {
            $todayTiming = null;
            $nextTiming = null;
            $latestAnnouncement = null;
        }

        $prayers = $this->mapPrayers($todayTiming);
        $nextPrayers = $this->mapPrayers($nextTiming);
        $showJumuah = $this->shouldShowJumuah($todayTiming);

        return view('prayer-live', compact('todayTiming', 'prayers', 'showJumuah', 'nextTiming', 'nextPrayers', 'latestAnnouncement'));
    }

    public function showPage(Page $page)
    {
        if ($page->is_home || $page->slug === 'home') {
            return redirect()->route('home');
        }

        return view('pages.show', compact('page'));
    }

    protected function resolveActiveTiming(): ?PrayerTiming
    {
        return PrayerTiming::query()->whereDate('date', $this->prayerNow()->toDateString())->first()
            ?? PrayerTiming::query()->upcoming()->first();
    }

    protected function resolveNextTiming(?PrayerTiming $timing): ?PrayerTiming
    {
        if (! $timing?->date) {
            return null;
        }

        return PrayerTiming::query()
            ->whereDate('date', '>', $timing->date->toDateString())
            ->orderBy('date')
            ->first();
    }

    protected function mapPrayers(?PrayerTiming $timing)
    {
        if (! $timing) {
            return collect();
        }

        $dhuhrLabel = $this->shouldShowJumuah($timing) ? __('ui.prayer.jumuah') : __('ui.prayer.dhuhr');
        $dhuhrTime = $this->shouldShowJumuah($timing)
            ? $this->normalizePrayerTime($timing->jumuah)
            : $this->normalizePrayerTime($timing->dhuhr);

        return collect([
            ['name' => __('ui.prayer.fajr'), 'time' => $this->normalizePrayerTime($timing->fajr)],
            ['name' => __('ui.prayer.sunrise'), 'time' => $this->normalizePrayerTime($timing->sunrise)],
            ['name' => $dhuhrLabel, 'time' => $dhuhrTime],
            ['name' => __('ui.prayer.asr'), 'time' => $this->normalizePrayerTime($timing->asr)],
            ['name' => __('ui.prayer.maghrib'), 'time' => $this->normalizePrayerTime($timing->maghrib)],
            ['name' => __('ui.prayer.isha'), 'time' => $this->normalizePrayerTime($timing->isha)],
        ]);
    }

    protected function shouldShowJumuah(?PrayerTiming $timing): bool
    {
        return (bool) ($timing?->date?->isFriday() && filled($timing?->jumuah));
    }

    protected function normalizePrayerTime(?string $time): ?string
    {
        if (! filled($time)) {
            return null;
        }

        $time = trim($time);

        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time . ':00';
        }

        return $time;
    }

    protected function prayerNow(): Carbon
    {
        return now(self::PRAYER_TIMEZONE);
    }

    protected function resolvePosterSlides(): array
    {
        $currentMonth = $this->prayerNow()->startOfMonth();
        $monthStarts = collect([
            $currentMonth->copy()->subMonth(),
            $currentMonth->copy(),
            $currentMonth->copy()->addMonth(),
        ]);

        $slides = $monthStarts
            ->map(function (Carbon $monthStart, int $index) use ($currentMonth) {
                $monthEnd = $monthStart->copy()->endOfMonth();

                $template = PrayerPosterTemplate::query()
                    ->where('is_published', true)
                    ->whereDate('start_date', '<=', $monthStart->toDateString())
                    ->whereDate('end_date', '>=', $monthEnd->toDateString())
                    ->latest('updated_at')
                    ->first();

                if (! $template) {
                    return null;
                }

                return [
                    'template' => $template,
                    'payload' => PrayerPosterBuilder::posterData($template),
                    'month_key' => $monthStart->format('Y-m'),
                    'month_label' => $monthStart->translatedFormat('F Y'),
                    'position' => $index === 0 ? 'previous' : ($index === 1 ? 'current' : 'next'),
                ];
            })
            ->filter()
            ->values();

        $activeIndex = max(0, $slides->search(fn (array $slide) => $slide['position'] === 'current'));

        return [$slides, $activeIndex === false ? 0 : $activeIndex];
    }
}
