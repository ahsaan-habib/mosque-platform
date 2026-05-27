@php($title = __('ui.nav.prayer_times'))
@php($siteName = $siteSettings?->localized('site_name') ?? 'Joensuu mosque Masjid (PKIY) المسجد')
@php(
    $prayerWidgetTranslations = json_encode(
        [
            'allCompleted' => __('ui.prayer.all_completed'),
            'noUpcoming' => __('ui.prayer.no_upcoming'),
            'scheduleCompleted' => __('ui.prayer.schedule_completed'),
            'futureUpdate' => __('ui.prayer.future_update'),
            'beginsIn' => __('ui.prayer.begins_in_suffix'),
            'atLabel' => __('ui.common.at')
        ],
        JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_TAG | JSON_HEX_QUOT
    )
)
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteName . ' | ' . __('ui.nav.prayer_times') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700|amiri:400,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="prayer-live-screen">
    <style>
        .prayer-live-floating-controls {
            position: fixed;
            inset: 1.25rem 1.25rem auto;
            z-index: 30;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.85rem;
            pointer-events: none;
        }

        .prayer-live-floating-controls>* {
            pointer-events: auto;
        }

        .prayer-live-back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.65rem 1.05rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(255, 255, 255, 0.16);
            color: #009776;
            backdrop-filter: blur(18px);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.18);
            transition: opacity 0.45s ease, transform 0.45s ease, background 0.2s ease, border-color 0.2s ease;
        }

        .prayer-live-back-button:hover {
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .prayer-live-back-button.is-hidden {
            opacity: 0;
            pointer-events: none;
            transform: translateY(-10px);
        }

        .prayer-live-back-button__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.85rem;
            height: 1.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
        }

        .prayer-live-language-switcher {
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            padding: 0.45rem 0.55rem;
            backdrop-filter: blur(18px);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.18);
        }

        @media (max-width: 640px) {
            .prayer-live-floating-controls {
                inset: 0.85rem 0.85rem auto;
                gap: 0.65rem;
            }

            .prayer-live-grid {
                padding-top: 5.5rem;
            }

            .prayer-live-back-button {
                padding: 0.65rem 0.9rem;
                gap: 0.45rem;
                font-size: 0.88rem;
                flex: 0 1 auto;
            }

            .prayer-live-back-button__label {
                max-width: 5rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .prayer-live-language-switcher {
                padding: 0.35rem 0.45rem;
                transform: scale(0.94);
                transform-origin: top right;
            }
        }
    </style>
    <div class="prayer-live-floating-controls">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
            class="prayer-live-back-button" data-temporary-back-button>
            <span class="prayer-live-back-button__icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                    <path fill-rule="evenodd"
                        d="M17 10a.75.75 0 0 1-.75.75H5.56l3.22 3.22a.75.75 0 1 1-1.06 1.06l-4.5-4.5a.75.75 0 0 1 0-1.06l4.5-4.5a.75.75 0 0 1 1.06 1.06L5.56 9.25h10.69A.75.75 0 0 1 17 10Z"
                        clip-rule="evenodd" />
                </svg>
            </span>
            <span class="prayer-live-back-button__label">{{ __('ui.nav.home') }}</span>
        </a>
        <x-language-switcher class="prayer-live-language-switcher" />
    </div>
    <div class="prayer-live-backdrop">
        <img src="{{ $siteSettings?->resolved_live_prayer_background_url ?? 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?auto=format&fit=crop&w=1400&q=80' }}"
            alt="{{ $siteName }}" class="prayer-live-backdrop-image">

        <div class="prayer-live-backdrop-overlay"></div>
        <div class="prayer-live-lights prayer-live-lights-one"></div>
        <div class="prayer-live-lights prayer-live-lights-two"></div>
        <div class="prayer-live-lights prayer-live-lights-three"></div>
        <div class="prayer-live-spark prayer-live-spark-one"></div>
        <div class="prayer-live-spark prayer-live-spark-two"></div>
        <div class="prayer-live-spark prayer-live-spark-three"></div>
    </div>
    <main class="prayer-live-grid" data-prayer-widget
        @if ($todayTiming) data-prayer-date="{{ $todayTiming->date?->format('Y-m-d') }}" data-prayers='@json($prayers)' @endif
        @if ($nextTiming) data-next-prayer-date="{{ $nextTiming->date?->format('Y-m-d') }}" data-next-prayers='@json($nextPrayers)' @endif
        data-translations='{{ $prayerWidgetTranslations }}' data-live-prayer-screen>
        <section class="prayer-live-hero">
            <p class="section-kicker">{{ __('ui.nav.prayer_times') }}</p>
            <h1 class="prayer-live-title mt-4 max-w-4xl font-semibold leading-tight">
                {{ $siteName }}</h1>
            <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">{{ __('ui.prayer.today_live_copy') }}</p>
            <div class="prayer-live-hero-panels mt-10 grid gap-5">
                <div class="prayer-live-card">
                    <p class="text-xs uppercase tracking-[0.35em] text-emerald-700/55">
                        {{ __('ui.common.current_time') }}</p>
                    <p class="prayer-live-clock" data-live-clock>--:--:--</p>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ now()->timezone(config('app.timezone'))->format('l, d M Y') }}</p>
                </div>
                <div class="prayer-live-card prayer-live-card-featured">
                    <div class="prayer-live-card-featured__countdown">
                        <p class="prayer-live-featured-countdown" data-next-prayer-digital>
                            {{ $todayTiming ? '--:--:--' : '--:--:--' }}</p>
                        <div class="prayer-live-next-progress mt-4 prayer-countdown-bar">
                            <span data-next-prayer-progress></span>
                        </div>
                        <div class="prayer-live-next-countdown mt-5 prayer-live-countdown" data-next-prayer-countdown>
                            {{ $todayTiming ? __('ui.prayer.calculating') : __('ui.prayer.today_soon') }}
                        </div>
                    </div>
                    <div class="prayer-live-card-featured__meta">
                        <p class="text-xs uppercase tracking-[0.35em] text-emerald-700/55">
                            {{ __('ui.prayer.next_prayer') }}</p>
                        <p class="prayer-live-next-name mt-4 text-4xl font-semibold text-slate-900 md:text-5xl"
                            data-next-prayer-name>{{ $todayTiming ? 'Loading...' : __('ui.prayer.coming_soon') }}</p>
                        <p class="prayer-live-next-time mt-3 text-lg text-slate-600" data-next-prayer-time>
                            {{ $todayTiming ? __('ui.prayer.waiting') : __('ui.prayer.check_back') }}</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="prayer-live-table-wrap">
            <div class="prayer-live-table">
                @forelse ($prayers as $prayer)
                    <article class="prayer-live-row">
                        <div>
                            <p class="text-sm uppercase tracking-[0.35em] text-slate-400">
                                {{ __('ui.prayer.prayer_label') }}</p>
                            <p class="mt-2 text-3xl font-semibold">{{ $prayer['name'] }}</p>
                        </div>
                        <p class="prayer-digital text-5xl text-emerald-700">
                            {{ \Illuminate\Support\Carbon::createFromFormat('H:i:s', $prayer['time'])->format('H:i') }}
                        </p>
                    </article>
                @empty
                    <div class="prayer-live-card">{{ __('ui.prayer.today_soon') }}</div>
                @endforelse
            </div>
        </section>
    </main>
    @if ($latestAnnouncement)
        <div class="prayer-live-marquee-wrap" aria-label="{{ __('ui.common.latest_announcement') }}">
            <div class="prayer-live-marquee">
                <div class="prayer-live-marquee__track">
                    <span class="prayer-live-marquee__badge">{{ __('ui.common.latest_announcement') }}</span>
                    <span
                        class="prayer-live-marquee__text">{{ $latestAnnouncement->localized('title') }}{{ $latestAnnouncement->localized('summary') ? ' - ' . $latestAnnouncement->localized('summary') : '' }}</span>
                    <span class="prayer-live-marquee__divider"></span>
                    <span class="prayer-live-marquee__badge">{{ __('ui.common.latest_announcement') }}</span>
                    <span
                        class="prayer-live-marquee__text">{{ $latestAnnouncement->localized('title') }}{{ $latestAnnouncement->localized('summary') ? ' - ' . $latestAnnouncement->localized('summary') : '' }}</span>
                </div>
            </div>
        </div>
    @endif
    <script>
        (() => {
            const backButton = document.querySelector('[data-temporary-back-button]');

            if (!backButton) {
                return;
            }

            window.setTimeout(() => {
                backButton.classList.add('is-hidden');
            }, 120000);
        })();

        // Register SW for prayer notifications
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
        }
    </script>
</body>

</html>
