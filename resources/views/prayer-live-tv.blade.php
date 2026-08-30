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
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <title>{{ $siteName . ' | ' . __('ui.nav.prayer_times') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700|amiri:400,700" rel="stylesheet" />
    @if (($standaloneLive ?? false) && filled($viteAssets['css'] ?? null))
        <link rel="preload" as="style" href="{{ $viteAssets['css'] }}">
        <link rel="stylesheet" href="{{ $viteAssets['css'] }}">
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="prayer-live-screen">
    <style>
        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            overflow: hidden;
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        body.prayer-live-screen {
            min-height: 100vh;
            min-height: 100dvh;
            overflow: hidden;
        }

        .tv-stage {
            position: relative;
            width: 100vw;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
        }

        .tv-scale {
            position: absolute;
            inset: 0 auto auto 0;
            width: 1920px;
            height: 1080px;
            overflow: hidden;
            transform-origin: top left;
            will-change: transform;
        }

        .tv-scale .prayer-live-screen-shell {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .tv-scale .prayer-live-floating-controls {
            position: absolute;
        }

        .tv-scale .prayer-live-grid {
            box-sizing: border-box;
            width: min(90rem, calc(100% - 2.5rem));
            min-height: 0;
            height: calc(100% - 6.15rem);
            padding: 4rem 0 3.15rem;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.15rem;
        }

        .tv-scale .prayer-live-hero,
        .tv-scale .prayer-live-table-wrap {
            padding: 1.7rem;
        }

        .tv-scale .section-kicker {
            color: rgba(4, 120, 87, 0.72);
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.38em;
        }

        .tv-scale .prayer-live-card>.text-xs,
        .tv-scale .prayer-live-card-featured__meta>.text-xs,
        .tv-scale .prayer-live-row .text-sm {
            color: rgba(4, 120, 87, 0.68);
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: 0.34em;
        }

        .tv-scale .prayer-live-card>.text-sm {
            color: rgba(51, 65, 85, 0.82);
            font-size: 1.08rem;
            font-weight: 600;
        }

        .tv-scale .prayer-live-title {
            font-size: clamp(3rem, 3.45vw, 4.15rem);
            line-height: 0.95;
        }

        .tv-scale .prayer-live-hero>p:not(.section-kicker) {
            max-width: 42rem;
            font-size: 1.22rem;
            line-height: 1.65;
        }

        .tv-scale .prayer-live-card {
            padding: 1.15rem 1.25rem;
        }

        .tv-scale .prayer-live-hero-panels {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .tv-scale .prayer-live-card-featured {
            grid-template-columns: minmax(17rem, 20rem) minmax(0, 1fr);
            min-height: 12.8rem;
            align-items: center;
        }

        .tv-scale .prayer-live-card-featured__meta {
            order: 2;
            text-align: left;
            padding-right: 0;
            padding-left: 1.25rem;
            border-left: 1px solid rgba(6, 95, 70, 0.08);
        }

        .tv-scale .prayer-live-card-featured__countdown {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100%;
            order: 1;
            width: 100%;
            padding-top: 0;
            padding-right: 0.85rem;
            padding-left: 0;
            border-top: 0;
            border-left: 0;
        }

        .tv-scale .prayer-live-card-featured [data-next-prayer-name] {
            text-align: left;
            font-size: clamp(2.35rem, 2.35vw, 3rem);
        }

        .tv-scale .prayer-live-card-featured [data-next-prayer-time] {
            font-size: 1.18rem;
            line-height: 1.45;
        }

        .tv-scale .prayer-live-featured-countdown {
            font-size: clamp(3rem, 3.75vw, 4.35rem);
        }

        .tv-scale .prayer-live-clock {
            font-size: clamp(2.65rem, 3.9vw, 4.25rem);
        }

        .tv-scale .prayer-live-next-countdown {
            width: min(100%, 16.5rem);
            margin-inline: auto;
            font-size: 1.05rem;
        }

        .tv-scale .prayer-live-table {
            overflow-y: auto;
            padding-right: 0.15rem;
            gap: 0.9rem;
            grid-template-rows: repeat(6, minmax(0, 1fr));
            align-content: stretch;
        }

        .tv-scale .prayer-live-row {
            min-height: 0;
            padding: 1rem 1.15rem;
        }

        .tv-scale .prayer-live-row .text-3xl {
            font-size: 2.05rem;
        }

        .tv-scale .prayer-live-row .text-5xl {
            font-size: 3.45rem;
        }

        .tv-scale .prayer-live-marquee-wrap {
            position: absolute;
            inset: auto 0 0 0;
        }

        /* ── Prayer table: name | azan | iqama ──────────────────────────────
           One column track shared by the header and every row, so the numbers
           line up under their labels. Nothing here changes the 1920x1080 stage,
           the 6-row grid or any existing font size — the row keeps the height
           it had and gains a third cell. */
        .prayer-times-cols {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 9.6rem 9.6rem;
            align-items: center;
            gap: 0.75rem;
        }

        .prayer-times-head {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 9.6rem 9.6rem;
            align-items: center;
            gap: 0.75rem;
            padding: 0 1.15rem 0.7rem;
            margin-bottom: 0.15rem;
            border-bottom: 1px solid rgba(6, 95, 70, 0.1);
        }

        .prayer-times-head__cell {
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            color: rgba(4, 120, 87, 0.68);
            /* Smaller and tighter than the page's other kickers on purpose:
               these two labels have to sit inside the width of the numbers
               they name, and a header that overruns its own column is worse
               than a header a shade smaller. */
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .prayer-times-head__cell--time {
            justify-content: center;
        }

        .prayer-times-head__icon {
            width: 1.15rem;
            height: 1.15rem;
            flex: none;
        }

        .prayer-live-row.prayer-times-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 9.6rem 9.6rem;
            align-items: center;
            gap: 0.75rem;
        }

        .prayer-times-row__name {
            display: flex;
            align-items: center;
            gap: 0.95rem;
            min-width: 0;
        }

        .prayer-times-row__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.4rem;
            height: 3.4rem;
            flex: none;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(6, 95, 70, 0.1);
            color: rgba(4, 120, 87, 0.85);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
            transition: background 200ms ease, color 200ms ease, border-color 200ms ease;
        }

        .prayer-times-row__glyph {
            width: 1.85rem;
            height: 1.85rem;
        }

        .prayer-times-row__text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .prayer-times-row__label {
            font-size: 2.05rem;
            font-weight: 600;
            line-height: 1.1;
            color: #0f172a;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .prayer-times-row__azan,
        .prayer-times-row__iqama {
            text-align: center;
            font-size: 2.6rem;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        /* The azan carries the weight: it is the call, and the iqama is a
           second time that must not compete with it at ten metres. */
        .prayer-times-row__azan {
            color: #047857;
            font-weight: 700;
        }

        .prayer-times-row__iqama {
            color: rgba(15, 23, 42, 0.72);
            font-weight: 500;
        }

        /* ── The waqt we are inside right now ───────────────────────────────
           Read across a room, so it is a filled row rather than a tint: the
           point of this screen is answering "which prayer are we in" without
           anybody working it out from the clock. */
        .prayer-live-row.prayer-times-row.is-current {
            border-color: rgba(4, 120, 87, 0.55);
            background: linear-gradient(180deg, rgba(4, 120, 87, 0.97), rgba(4, 120, 87, 0.88));
            box-shadow:
                0 20px 46px rgba(4, 120, 87, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .prayer-times-row.is-current .prayer-times-row__label {
            color: #ffffff;
        }

        .prayer-times-row.is-current .prayer-times-row__azan {
            color: #ffffff;
        }

        .prayer-times-row.is-current .prayer-times-row__iqama {
            color: rgba(255, 255, 255, 0.88);
        }

        .prayer-times-row.is-current .prayer-times-row__icon {
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.34);
            color: #ffffff;
        }

        /* A quiet pulse says "now" without the row ever blinking out — this
           screen is on a wall all day and a flashing element is unreadable. */
        .prayer-times-row.is-current .prayer-times-row__now {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-top: 0.3rem;
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .prayer-times-row__now {
            display: none;
        }

        .prayer-times-row__now-dot {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 999px;
            background: currentColor;
            animation: prayer-now-pulse 2.4s ease-in-out infinite;
        }

        @keyframes prayer-now-pulse {
            0%, 100% { opacity: 0.35; }
            50%      { opacity: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            .prayer-times-row__now-dot {
                animation: none;
                opacity: 1;
            }
        }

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
    <div class="tv-stage">
        <div class="tv-scale" id="tvScale">
            <div class="prayer-live-screen-shell">
                <div class="prayer-live-floating-controls">
        <a href="{{ ($standaloneLive ?? false) ? config('app.url') : (url()->previous() !== url()->current() ? url()->previous() : route('home')) }}"
            class="prayer-live-back-button" data-temporary-back-button>
                        <span class="prayer-live-back-button__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                class="h-5 w-5">
                                <path fill-rule="evenodd"
                                    d="M17 10a.75.75 0 0 1-.75.75H5.56l3.22 3.22a.75.75 0 1 1-1.06 1.06l-4.5-4.5a.75.75 0 0 1 0-1.06l4.5-4.5a.75.75 0 0 1 1.06 1.06L5.56 9.25h10.69A.75.75 0 0 1 17 10Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </span>
                        <span class="prayer-live-back-button__label">{{ __('ui.nav.home') }}</span>
                    </a>
        @unless ($standaloneLive ?? false)
            <x-language-switcher class="prayer-live-language-switcher" />
        @endunless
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
                        <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">
                            {{ __('ui.prayer.today_live_copy') }}</p>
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
                                    <div class="prayer-live-next-countdown mt-5 prayer-live-countdown"
                                        data-next-prayer-countdown>
                                        {{ $todayTiming ? __('ui.prayer.calculating') : __('ui.prayer.today_soon') }}
                                    </div>
                                </div>
                                <div class="prayer-live-card-featured__meta">
                                    <p class="text-xs uppercase tracking-[0.35em] text-emerald-700/55">
                                        {{ __('ui.prayer.next_prayer') }}</p>
                                    <p class="prayer-live-next-name mt-4 text-4xl font-semibold text-slate-900 md:text-5xl"
                                        data-next-prayer-name>
                                        {{ $todayTiming ? 'Loading...' : __('ui.prayer.coming_soon') }}</p>
                                    <p class="prayer-live-next-time mt-3 text-lg text-slate-600" data-next-prayer-time>
                                        {{ $todayTiming ? __('ui.prayer.waiting') : __('ui.prayer.check_back') }}</p>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="prayer-live-table-wrap">
                        {{-- Column header. Three names for three numbers: without it
                             the azan and the iqama are two times in a row with
                             nothing saying which is which. --}}
                        <div class="prayer-times-head" aria-hidden="true">
                            <span class="prayer-times-head__cell">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="prayer-times-head__icon">
                                    <path d="M4 21h16" />
                                    <path d="M7 21V9.5L12 5l5 4.5V21" />
                                    <path d="M12 5V2.6" />
                                    <path d="M10.2 21v-4a1.8 1.8 0 0 1 3.6 0v4" />
                                </svg>
                                {{ __('ui.prayer.prayer_label') }}
                            </span>
                            <span class="prayer-times-head__cell prayer-times-head__cell--time">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="prayer-times-head__icon">
                                    <path d="M4 9.5v5h3l4 3.5V6L7 9.5H4Z" />
                                    <path d="M15.2 9.2a4 4 0 0 1 0 5.6" />
                                    <path d="M17.9 6.5a7.8 7.8 0 0 1 0 11" />
                                </svg>
                                {{ __('ui.prayer.azan_time') }}
                            </span>
                            <span class="prayer-times-head__cell prayer-times-head__cell--time">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="prayer-times-head__icon">
                                    <circle cx="12" cy="12" r="8.4" />
                                    <path d="M12 7.4V12l3 1.8" />
                                </svg>
                                {{ __('ui.prayer.iqama_time') }}
                            </span>
                        </div>
                        <div class="prayer-live-table" data-prayer-rows>
                            @forelse ($prayers as $prayer)
                                <article class="prayer-live-row prayer-times-row"
                                    data-prayer-key="{{ $prayer['key'] }}"
                                    data-prayer-time="{{ $prayer['time'] }}">
                                    <div class="prayer-times-row__name">
                                        <span class="prayer-times-row__icon" aria-hidden="true">
                                            <x-prayer-icon :prayer="$prayer['key']" class="prayer-times-row__glyph" />
                                        </span>
                                        <span class="prayer-times-row__text">
                                            <span class="prayer-times-row__label">{{ $prayer['name'] }}</span>
                                            <span class="prayer-times-row__now">
                                                <span class="prayer-times-row__now-dot"></span>{{ __('ui.prayer.now') }}
                                            </span>
                                        </span>
                                    </div>
                                    <p class="prayer-digital prayer-times-row__azan">
                                        {{ \Illuminate\Support\Carbon::createFromFormat('H:i:s', $prayer['time'])->format('H:i') }}
                                    </p>
                                    <p class="prayer-digital prayer-times-row__iqama">
                                        {{-- Sunrise is not prayed, so it has no congregation
                                             and shows a dash rather than an invented time. --}}
                                        {{ $prayer['iqama'] ?? '—' }}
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
                                <span
                                    class="prayer-live-marquee__badge">{{ __('ui.common.latest_announcement') }}</span>
                                <span
                                    class="prayer-live-marquee__text">{{ $latestAnnouncement->localized('title') }}{{ $latestAnnouncement->localized('summary') ? ' - ' . $latestAnnouncement->localized('summary') : '' }}</span>
                                <span class="prayer-live-marquee__divider"></span>
                                <span
                                    class="prayer-live-marquee__badge">{{ __('ui.common.latest_announcement') }}</span>
                                <span
                                    class="prayer-live-marquee__text">{{ $latestAnnouncement->localized('title') }}{{ $latestAnnouncement->localized('summary') ? ' - ' . $latestAnnouncement->localized('summary') : '' }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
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

        (() => {
            window.setTimeout(() => {
                window.location.reload();
            }, 60 * 60 * 1000);
        })();

        // ── Which waqt are we in right now ───────────────────────────────────
        // The current prayer is the last one whose azan has passed. Before
        // Fajr that is yesterday's Isha, whose window genuinely runs through
        // the night — so the list wraps rather than highlighting nothing.
        //
        // Computed in the browser on a tick, never baked into the HTML: this
        // page is rendered once and left on a wall for hours, so a highlight
        // decided at render time would be wrong within the hour.
        (() => {
            const rows = Array.from(document.querySelectorAll('[data-prayer-rows] .prayer-times-row'));

            if (!rows.length) {
                return;
            }

            const minutesOf = (row) => {
                const parts = (row.dataset.prayerTime || '').split(':');

                if (parts.length < 2) {
                    return null;
                }

                return (parseInt(parts[0], 10) * 60) + parseInt(parts[1], 10);
            };

            const markCurrent = () => {
                const now = new Date();
                const nowMinutes = (now.getHours() * 60) + now.getMinutes();

                let current = null;

                rows.forEach((row) => {
                    const at = minutesOf(row);

                    if (at !== null && at <= nowMinutes) {
                        current = row;
                    }
                });

                // Nothing today has started yet, so we are still inside the
                // last waqt of the night before.
                if (!current) {
                    current = rows[rows.length - 1];
                }

                rows.forEach((row) => {
                    row.classList.toggle('is-current', row === current);
                });
            };

            markCurrent();
            window.setInterval(markCurrent, 15000);
        })();

        (() => {
            const prayerWidget = document.querySelector('[data-prayer-widget]');
            const liveClockElements = document.querySelectorAll('[data-live-clock]');

            const updateLiveClock = () => {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');

                liveClockElements.forEach((element) => {
                    element.textContent = `${hours}:${minutes}:${seconds}`;
                });
            };

            if (!prayerWidget) {
                updateLiveClock();
                window.setInterval(updateLiveClock, 1000);
                return;
            }

            const prayerData = JSON.parse(prayerWidget.dataset.prayers || '[]');
            const date = prayerWidget.dataset.prayerDate;
            const nextPrayerData = JSON.parse(prayerWidget.dataset.nextPrayers || '[]');
            const nextPrayerDate = prayerWidget.dataset.nextPrayerDate;
            const translations = JSON.parse(prayerWidget.dataset.translations || '{}');
            const nameEl = prayerWidget.querySelector('[data-next-prayer-name]');
            const timeEl = prayerWidget.querySelector('[data-next-prayer-time]');
            const countdownEl = prayerWidget.querySelector('[data-next-prayer-countdown]');
            const countdownLabelEl = prayerWidget.querySelector('[data-next-prayer-label]');
            const digitalEl = prayerWidget.querySelector('[data-next-prayer-digital]');
            const progressEl = prayerWidget.querySelector('[data-next-prayer-progress]');

            const findUpcomingPrayer = (prayers, prayerDate, now) => {
                if (!prayerDate || !prayers.length) {
                    return null;
                }

                for (const prayer of prayers) {
                    if (!prayer.time) {
                        continue;
                    }

                    const prayerTime = new Date(`${prayerDate}T${String(prayer.time).slice(0, 5)}:00`);

                    if (Number.isNaN(prayerTime.getTime())) {
                        continue;
                    }

                    if (prayerTime.getTime() > now.getTime()) {
                        return {
                            ...prayer,
                            prayerTime,
                            prayerDate
                        };
                    }
                }

                return null;
            };

            const getNextPrayer = (now) => findUpcomingPrayer(prayerData, date, now)
                ?? findUpcomingPrayer(nextPrayerData, nextPrayerDate, now);

            const formatPrayerDate = (prayerDate) => {
                if (!prayerDate) {
                    return '';
                }

                return new Date(`${prayerDate}T00:00:00`).toLocaleDateString(document.documentElement.lang || undefined, {
                    day: '2-digit',
                    month: 'short'
                });
            };

            const updateWidget = () => {
                const now = new Date();
                const nextPrayer = getNextPrayer(now);

                if (!nextPrayer) {
                    if (nameEl) nameEl.textContent = translations.allCompleted || 'All prayers completed';
                    if (timeEl) timeEl.textContent = translations.noUpcoming || 'No upcoming prayer timing is available yet.';
                    if (countdownLabelEl) countdownLabelEl.textContent = translations.scheduleCompleted || 'Prayer schedule completed';
                    if (countdownEl) countdownEl.textContent = translations.futureUpdate || 'The next update appears when a future prayer schedule is available.';
                    if (digitalEl) digitalEl.textContent = '00:00:00';
                    if (progressEl) progressEl.style.width = '100%';
                    return;
                }

                const diff = Math.max(nextPrayer.prayerTime.getTime() - now.getTime(), 0);
                const hours = Math.floor(diff / 1000 / 60 / 60);
                const minutes = Math.floor((diff / 1000 / 60) % 60);
                const seconds = Math.floor((diff / 1000) % 60);
                const totalSeconds = Math.max(Math.floor(diff / 1000), 0);
                const daySeconds = 24 * 60 * 60;
                const progress = Math.min(100, Math.max(8, (totalSeconds / daySeconds) * 100));

                if (nameEl) nameEl.textContent = nextPrayer.name;
                if (timeEl) timeEl.textContent = `${formatPrayerDate(nextPrayer.prayerDate)} ${translations.atLabel || 'at'} ${String(nextPrayer.time).slice(0, 5)}`;
                if (countdownLabelEl) countdownLabelEl.textContent = `${nextPrayer.name} ${translations.beginsIn || 'begins in'}`;
                if (countdownEl) countdownEl.textContent = `${formatPrayerDate(nextPrayer.prayerDate)} ${translations.atLabel || 'at'} ${String(nextPrayer.time).slice(0, 5)}`;
                if (digitalEl) {
                    digitalEl.textContent = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                }
                if (progressEl) {
                    progressEl.style.width = `${progress}%`;
                }
            };

            updateLiveClock();
            updateWidget();
            window.setInterval(updateLiveClock, 1000);
            window.setInterval(updateWidget, 1000);
        })();

        (() => {
            const baseWidth = 1920;
            const baseHeight = 1080;
            const tvScale = document.getElementById('tvScale');

            if (!tvScale) {
                return;
            }

            let frameId = null;

            const fitTvScreen = () => {
                const viewportWidth = window.innerWidth;
                const viewportHeight = window.innerHeight;
                const scale = Math.min(viewportWidth / baseWidth, viewportHeight / baseHeight);
                const offsetX = (viewportWidth - (baseWidth * scale)) / 2;
                const offsetY = (viewportHeight - (baseHeight * scale)) / 2;

                tvScale.style.transform = `translate(${offsetX}px, ${offsetY}px) scale(${scale})`;
            };

            const requestFit = () => {
                if (frameId !== null) {
                    window.cancelAnimationFrame(frameId);
                }

                frameId = window.requestAnimationFrame(() => {
                    fitTvScreen();
                    frameId = null;
                });
            };

            requestFit();
            window.addEventListener('resize', requestFit, {
                passive: true
            });
            window.addEventListener('orientationchange', requestFit, {
                passive: true
            });
        })();
    </script>
</body>

</html>
