@php($title = __('ui.nav.home'))
@php($siteName = $siteSettings?->localized('site_name') ?? config('mosque.name', 'Your Mosque'))
@php($siteLocation = $siteSettings?->localized('location') ?? config('mosque.location', 'City, Country'))
@php($heroTagline = $siteSettings?->localized('hero_tagline'))
@php($heroTitle = $page?->localized('hero_title') ?? $siteName)
@php($heroSubtitle = $page?->localized('hero_subtitle') ?? __('ui.home.hero_subtitle'))
@php($pageHighlights = $page?->localizedArray('highlights') ?: __('ui.home.highlights'))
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
@extends('layouts.app')
@push('head')
    @vite(['resources/css/home.css', 'resources/js/home.js'])
@endpush


@section('content')
<div class="hx">
    @if ($posterSlides->isNotEmpty())
        <style>
            .poster-carousel-shell {
                position: relative;
                overflow: hidden;
                border: 1px solid rgba(15, 23, 42, 0.08);
                border-radius: 2rem;
                background:
                    radial-gradient(circle at top left, rgba(16, 185, 129, 0.22), transparent 32%),
                    radial-gradient(circle at bottom right, rgba(245, 158, 11, 0.16), transparent 28%),
                    linear-gradient(145deg, #ffffff 0%, #f4fbf6 48%, #fffdf4 100%);
                box-shadow: 0 30px 80px rgba(15, 23, 42, 0.08);
            }

            .poster-carousel-shell::before {
                content: '';
                position: absolute;
                inset: -12% auto auto -8%;
                width: 14rem;
                height: 14rem;
                border-radius: 999px;
                background: rgba(16, 185, 129, 0.14);
                filter: blur(30px);
                animation: posterGlow 6s ease-in-out infinite;
            }

            .poster-carousel-shell::after {
                content: '';
                position: absolute;
                inset: auto -6% -12% auto;
                width: 15rem;
                height: 15rem;
                border-radius: 999px;
                background: rgba(249, 115, 22, 0.12);
                filter: blur(34px);
                animation: posterGlow 7s ease-in-out infinite reverse;
            }

            .poster-carousel-stage {
                position: relative;
                overflow: visible;
                transition: height .45s ease;
            }

            .poster-carousel-slide {
                position: absolute;
                inset: 0;
                padding: 2rem;
                opacity: 0;
                pointer-events: none;
                transform: translateX(44px) scale(0.97);
                transition: opacity .55s ease, transform .55s ease;
            }

            .poster-carousel-slide.is-active {
                opacity: 1;
                pointer-events: auto;
                transform: translateX(0) scale(1);
            }

            .poster-carousel-poster {
                position: relative;
                border-radius: 1.75rem;
                background: rgba(255, 255, 255, 0.72);
                padding: 1rem;
                box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.75), 0 24px 50px rgba(15, 23, 42, 0.12);
                backdrop-filter: blur(16px);
            }

            .poster-carousel-poster svg {
                display: block;
                width: 100%;
                height: auto;
                border-radius: 1.2rem;
                background: white;
            }

            .poster-carousel-dot.is-active {
                background: #047857;
                transform: scale(1.12);
            }

            @keyframes posterGlow {

                0%,
                100% {
                    transform: scale(1) translate3d(0, 0, 0);
                    opacity: .8;
                }

                50% {
                    transform: scale(1.08) translate3d(10px, -8px, 0);
                    opacity: 1;
                }
            }

            @media (max-width: 1024px) {}

            @media (max-width: 768px) {
                .poster-carousel-slide {
                    padding: 1rem;
                }
            }
        </style>
    @endif

    @php($heroPhoto = $page?->resolved_hero_image_url)
    {{-- A trailing Arabic name ("Masjid X مسجد ...") gets its own line, so Latin descenders never collide with it. --}}
    @php($heroTitleParts = preg_match('/^(.*\p{Latin}.*?)\s*(\p{Arabic}[\p{Arabic}\s]*)$/u', (string) $heroTitle, $m) ? [$m[1], $m[2]] : [$heroTitle, null])
    @php([$heroTitleMain, $heroTitleArabic] = $heroTitleParts)
    <section class="home-hero hx-hero hx-hero--photo relative overflow-hidden">
        <div class="home-hero__media" aria-hidden="true">
            @if ($heroPhoto)
                <img src="{{ $heroPhoto }}" alt="" class="home-hero__image">
            @else
                {{-- Default backdrop until the admin sets a hero photo. --}}
                <img src="{{ asset('images/home/hero-backdrop.webp') }}"
                    srcset="{{ asset('images/home/hero-backdrop-960.webp') }} 960w, {{ asset('images/home/hero-backdrop.webp') }} 1672w"
                    sizes="100vw" alt="" width="1672" height="941" fetchpriority="high"
                    class="home-hero__image home-hero__image--backdrop">
            @endif
        </div>
        <div class="hx-stars hx-hero-stars" aria-hidden="true"></div>
        <div class="site-container mx-auto grid gap-12 px-6 pb-16 pt-12 md:pb-24 md:pt-20 lg:grid-cols-[1.08fr_0.92fr] lg:items-stretch">
            <div class="reveal flex flex-col justify-center space-y-9">
                <div>
                    <span class="hx-pill">
                        <span class="hx-pill__dot" aria-hidden="true"></span>
                        {{ $siteLocation }}
                    </span>
                </div>
                <div class="space-y-6">
                    <p class="hx-greeting font-arabic">السلام عليكم ورحمة الله وبركاته</p>
                    @if ($heroTagline)
                        <p class="hx-tagline max-w-2xl">{{ $heroTagline }}</p>
                    @endif
                    <h1 class="hx-title max-w-4xl">
                        {{ $heroTitleMain }}
                        @if ($heroTitleArabic)
                            <span class="hx-title__ar font-arabic" lang="ar">{{ $heroTitleArabic }}</span>
                        @endif
                    </h1>
                    <p class="hx-lede max-w-2xl">{{ $heroSubtitle }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $page?->primary_cta_link ?? route('notices.index') }}" class="hx-btn hx-btn--primary">
                        {{ $page?->localized('primary_cta_text') ?? __('ui.home.view_notices') }}
                        <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" /></svg>
                    </a>
                    <a href="{{ route('prayer.live') }}" class="hx-btn hx-btn--ghost">{{ __('ui.nav.prayer_times') }}</a>
                    <a href="{{ route('donate') }}" class="hx-btn hx-btn--gold">{{ __('ui.home.support_masjid') }}</a>
                </div>
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach ($pageHighlights as $highlight)
                        <div class="hx-chip">
                            <span class="hx-chip__icon" aria-hidden="true">
                                @switch($loop->index % 3)
                                    @case(0)
                                        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd" /></svg>
                                    @break
                                    @case(1)
                                        <svg viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.94 32.94 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.933 32.933 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6Zm0 14.5a2 2 0 0 1-1.95-1.557 33.54 33.54 0 0 0 3.9 0A2 2 0 0 1 10 16.5Z" /></svg>
                                    @break
                                    @default
                                        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" /></svg>
                                @endswitch
                            </span>
                            <p>{{ $highlight }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="hx-hero-visual">
                <div class="hx-render hx-hero-crescent" data-hx-parallax="18" aria-hidden="true">
                    <img src="{{ asset('images/home/hero-crescent.webp') }}" alt="" width="406" height="440">
                </div>
            <div class="reveal hero-prayer-shell relative lg:flex lg:justify-end">
                <div class="hero-prayer-card prayer-spotlight" data-prayer-widget
                    @if ($todayTiming) data-prayer-date="{{ $todayTiming->date?->format('Y-m-d') }}" data-prayers='@json($prayers)' @endif
                    @if ($nextTiming) data-next-prayer-date="{{ $nextTiming->date?->format('Y-m-d') }}" data-next-prayers='@json($nextPrayers)' @endif
                    data-translations='{{ $prayerWidgetTranslations }}'>
                    <div class="hero-prayer-card__glow"></div>
                    <div class="hero-prayer-card__spark hero-prayer-card__spark--one"></div>
                    <div class="hero-prayer-card__spark hero-prayer-card__spark--two"></div>
                    <div class="relative z-[1]">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="hero-prayer-card__eyebrow">{{ __('ui.nav.prayer_times') }}</p>
                                <h2 class="mt-3 text-3xl font-semibold text-slate-950 md:text-[2rem]">
                                    {{ __('ui.prayer.today_glance') }}</h2>
                            </div>
                            <div class="hero-prayer-card__clock">
                                <span>{{ __('ui.common.local_time') }}</span>
                                <strong data-live-clock>--:--:--</strong>
                            </div>
                        </div>

                        <div class="hero-prayer-card__featured">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.35em] text-slate-700/70">
                                        {{ __('ui.prayer.next_salah') }}</p>
                                    <p class="mt-3 text-4xl font-semibold text-slate-950" data-next-prayer-name>
                                        {{ $todayTiming ? 'Loading...' : __('ui.prayer.coming_soon') }}</p>
                                    <p class="mt-3 text-sm text-slate-700/80" data-next-prayer-time>
                                        {{ $todayTiming ? __('ui.prayer.waiting') : __('ui.prayer.check_back') }}
                                    </p>
                                </div>
                                <div class="text-right text-sm text-slate-700/75">
                                    <p>{{ $siteLocation }}</p>
                                    <p class="mt-2">{{ $todayTiming?->date?->format('d M Y') ?? 'No timing set' }}</p>
                                </div>
                            </div>

                            <div class="mt-6 rounded-[1.8rem] bg-white/35 p-5 ring-1 ring-white/30 backdrop-blur-sm">
                                <p class="hero-prayer-card__countdown-label" data-next-prayer-label>
                                    {{ $todayTiming ? __('ui.prayer.next_begins_in') : __('ui.prayer.countdown') }}</p>
                                <p class="prayer-countdown-display mt-3 text-slate-950" data-next-prayer-digital>
                                    {{ $todayTiming ? '--:--:--' : '--:--:--' }}</p>
                                <div class="mt-4 prayer-countdown-bar prayer-countdown-bar--hero">
                                    <span data-next-prayer-progress></span>
                                </div>
                                <div class="mt-4 rounded-2xl bg-white/30 px-4 py-3 text-sm text-slate-800"
                                    data-next-prayer-countdown>
                                    {{ $todayTiming ? __('ui.prayer.waiting') : __('ui.prayer.today_soon') }}
                                </div>
                            </div>
                        </div>

                        <div class="hero-prayer-grid mt-3">
                            @forelse ($prayers as $prayer)
                                <div class="hero-prayer-row">
                                    <div class="flex items-center gap-3">
                                        <span class="hero-prayer-row__marker"></span>
                                        <p class="text-sm font-medium uppercase tracking-[0.3em] text-slate-800/75">
                                            {{ $prayer['name'] }}</p>
                                    </div>
                                    <p class="text-xl font-semibold text-slate-950">
                                        {{ \Illuminate\Support\Carbon::createFromFormat('H:i:s', $prayer['time'])->format('H:i') }}
                                    </p>
                                </div>
                            @empty
                                <div class="hero-prayer-row">
                                    <p class="text-sm text-slate-800/80">{{ __('ui.prayer.today_soon') }}</p>
                                </div>
                            @endforelse
                        </div>


                    </div>
                </div>
            </div>
            </div>
        </div>
    </section>

    {{-- <section class="site-container mx-auto px-6 py-8">
        <div class="rounded-[2rem] border border-emerald-900/10 bg-white p-8 shadow-[0_25px_80px_rgba(15,23,42,0.06)]">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="section-kicker">{{ __('ui.prayer.schedule') }}</p>
                    <h2 class="section-title">{{ __('ui.prayer.today_salats') }}</h2>
                    <p class="section-copy">{{ __('ui.prayer.schedule_copy') }}</p>
                </div>
            </div>
            <div class="mt-8 grid gap-4 md:grid-cols-6">
                @forelse ($prayers as $prayer)
                    <div class="glass-card prayer-card p-5">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $prayer['name'] }}</p>
                        <p class="mt-4 text-2xl font-semibold text-slate-900">
                            {{ \Illuminate\Support\Carbon::createFromFormat('H:i:s', $prayer['time'])->format('H:i') }}</p>
                    </div>
                @empty
                    <div class="glass-card col-span-full p-6 text-slate-600">{{ __('ui.prayer.today_soon') }}
                    </div>
                @endforelse
            </div>
        </div>
    </section> --}}

    {{-- Ramadan banner: only in Shaban and Ramadan, dates from the Hijri month starts. --}}
    @php($ramadanMonths = app(\App\Support\HijriMonths::class))
    @php($ramadanToday = \Carbon\CarbonImmutable::parse(now(config('mosque.timezone'))->toDateString()))
    @php($ramadanSeason = \App\Http\Controllers\RamadanController::season($ramadanMonths, $ramadanToday))
    @if ($ramadanSeason['in_ramadan'] || $ramadanMonths->resolve($ramadanToday)['month'] === 8)
        <section class="site-container mx-auto px-6 pt-10">
            <a href="{{ route('ramadan') }}" class="hx-rmd-banner" data-hx-reveal>
                <img class="hx-rmd-banner__bg" src="{{ asset('images/home/ramadan-night-960.webp') }}" alt="" width="960" height="540" loading="lazy">
                <div>
                    <p class="hx-rmd-greeting font-arabic" lang="ar" style="font-size: 1.5rem">رمضان مبارك</p>
                    <p class="hx-rmd-banner__title">
                        @if ($ramadanSeason['in_ramadan'])
                            {{ __('ui.ramadan.banner_during', ['year' => $ramadanSeason['year'], 'day' => $ramadanSeason['day_number'], 'total' => $ramadanSeason['length']]) }}
                        @else
                            {{ __('ui.ramadan.banner_before', ['year' => $ramadanSeason['year'], 'date' => $ramadanSeason['start']->locale(app()->getLocale())->translatedFormat('j F')]) }}
                            <span class="hx-rmd-badge {{ $ramadanSeason['start_confirmed'] ? 'hx-rmd-badge--ok' : '' }}" style="vertical-align: middle">{{ $ramadanSeason['start_confirmed'] ? __('ui.ramadan.confirmed') : __('ui.ramadan.expected') }}</span>
                        @endif
                    </p>
                </div>
                <span class="hx-btn hx-btn--gold">{{ __('ui.ramadan.banner_cta') }}</span>
            </a>
        </section>
    @endif

    @if ($page?->localized('body'))
        <section class="site-container mx-auto px-6 py-10 md:py-16">
            <div class="hx-welcome" data-hx-reveal>
                <div class="hx-stars hx-welcome__stars" aria-hidden="true"></div>
                <div class="hx-welcome__visual" aria-hidden="true">
                    <div class="hx-welcome__halo"></div>
                    <div class="hx-render hx-welcome__render" data-hx-parallax="20">
                        <img src="{{ asset('images/home/welcome-quran.webp') }}" alt="" width="518" height="520" loading="lazy">
                    </div>
                </div>
                <div class="hx-welcome__content">
                    <p class="hx-welcome__bismillah font-arabic" lang="ar">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ</p>
                    <p class="section-kicker">{{ __('ui.home.welcome_kicker') }}</p>
                    <div class="hx-welcome__body prose prose-slate max-w-none prose-strong:text-slate-900 prose-a:text-emerald-700">
                        {!! $page->localized('body') !!}
                    </div>
                    <div class="hx-ornament hx-welcome__ornament" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="6" width="12" height="12" /><rect x="6" y="6" width="12" height="12" transform="rotate(45 12 12)" /></svg>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($posterSlides->isNotEmpty())
        <section class="site-container mx-auto px-6 py-8">
            <div class="poster-carousel-shell reveal" data-poster-carousel data-active-index="{{ $activePosterIndex }}">
                <div
                    class="relative z-[1] flex flex-col gap-5 border-b border-emerald-900/10 px-8 py-8 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="section-kicker">{{ __('ui.prayer.monthly_poster') }}</p>
                        <h2 class="section-title">{{ __('ui.prayer.current_poster') }}</h2>
                        <p class="section-copy">{{ __('ui.prayer.poster_copy') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button"
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-5 py-3 text-sm font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50"
                            data-poster-download>
                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                fill="currentColor" class="h-5 w-5 text-emerald-700">
                                <path fill-rule="evenodd"
                                    d="M10 2.75a.75.75 0 0 1 .75.75v7.19l2.22-2.22a.75.75 0 1 1 1.06 1.06l-3.5 3.5a.75.75 0 0 1-1.06 0l-3.5-3.5a.75.75 0 1 1 1.06-1.06l2.22 2.22V3.5a.75.75 0 0 1 .75-.75ZM4.5 13.75A1.75 1.75 0 0 0 2.75 15.5v.75A1.75 1.75 0 0 0 4.5 18h11a1.75 1.75 0 0 0 1.75-1.75v-.75a1.75 1.75 0 0 0-1.75-1.75h-11Z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ __('ui.common.download_current_png') }}
                        </button>
                        <button type="button"
                            class="rounded-full border border-emerald-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50"
                            data-poster-prev>
                            {{ __('ui.common.previous') }}
                        </button>
                        <button type="button"
                            class="rounded-full bg-emerald-700 px-4 py-3 text-sm font-medium text-white transition hover:bg-emerald-800"
                            data-poster-next>
                            {{ __('ui.common.next') }}
                        </button>
                    </div>
                </div>

                <div class="poster-carousel-stage">
                    @foreach ($posterSlides as $slide)
                        <article class="poster-carousel-slide {{ $loop->index === $activePosterIndex ? 'is-active' : '' }}"
                            data-poster-slide
                            data-poster-download-name="{{ str($slide['template']->name)->slug()->value() ?: 'prayer-poster' }}-{{ $slide['month_key'] }}">
                            <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="inline-flex rounded-full border border-emerald-200 bg-white/80 px-4 py-2 text-xs font-semibold uppercase tracking-[0.32em] text-emerald-800">
                                        {{ $slide['month_label'] }}
                                    </span>
                                    @if ($slide['position'] === 'current')
                                        <span
                                            class="inline-flex rounded-full bg-emerald-700 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-white">
                                            {{ __('ui.common.current_month') }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-slate-600">{{ $slide['template']->title }}</p>
                            </div>

                            <div class="poster-carousel-poster">
                                @include('admin.prayer-posters.svg', $slide['payload'])
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($posterSlides->count() > 1)
                    <div class="relative z-[1] flex items-center justify-center gap-3 px-8 pb-8">
                        @foreach ($posterSlides as $slide)
                            <button type="button"
                                class="poster-carousel-dot h-3 w-3 rounded-full bg-emerald-200 transition" data-poster-dot
                                data-slide-index="{{ $loop->index }}"
                                aria-label="{{ __('ui.common.next') }} {{ $slide['month_label'] }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <script>
            (() => {
                const carousel = document.querySelector('[data-poster-carousel]');

                if (!carousel) {
                    return;
                }

                const slides = [...carousel.querySelectorAll('[data-poster-slide]')];
                const dots = [...carousel.querySelectorAll('[data-poster-dot]')];
                const prevButton = carousel.querySelector('[data-poster-prev]');
                const nextButton = carousel.querySelector('[data-poster-next]');
                const downloadButton = carousel.querySelector('[data-poster-download]');
                const stage = carousel.querySelector('.poster-carousel-stage');
                let activeIndex = Number(carousel.dataset.activeIndex || 0);

                const syncStageHeight = () => {
                    const activeSlide = slides[activeIndex];

                    if (!stage || !activeSlide) {
                        return;
                    }

                    stage.style.height = `${activeSlide.scrollHeight}px`;
                };

                const updateSlides = () => {
                    slides.forEach((slide, index) => {
                        slide.classList.toggle('is-active', index === activeIndex);
                    });

                    dots.forEach((dot, index) => {
                        dot.classList.toggle('is-active', index === activeIndex);
                    });

                    syncStageHeight();
                };

                const setActive = (nextIndex) => {
                    activeIndex = (nextIndex + slides.length) % slides.length;
                    updateSlides();
                };

                prevButton?.addEventListener('click', () => {
                    setActive(activeIndex - 1);
                });

                nextButton?.addEventListener('click', () => {
                    setActive(activeIndex + 1);
                });

                dots.forEach((dot) => {
                    dot.addEventListener('click', () => {
                        setActive(Number(dot.dataset.slideIndex || 0));
                    });
                });

                downloadButton?.addEventListener('click', () => {
                    const activeSlide = slides[activeIndex];
                    const svg = activeSlide?.querySelector('svg');

                    if (!svg) {
                        return;
                    }

                    const serializer = new XMLSerializer();
                    const svgMarkup = serializer.serializeToString(svg);
                    const svgBlob = new Blob([svgMarkup], {
                        type: 'image/svg+xml;charset=utf-8'
                    });
                    const svgUrl = URL.createObjectURL(svgBlob);
                    const image = new Image();

                    image.onload = () => {
                        const viewBox = svg.viewBox.baseVal;
                        const width = Math.round(viewBox?.width || svg.clientWidth || 1240);
                        const height = Math.round(viewBox?.height || svg.clientHeight || 1754);
                        const canvas = document.createElement('canvas');
                        const context = canvas.getContext('2d');

                        canvas.width = width;
                        canvas.height = height;

                        if (!context) {
                            URL.revokeObjectURL(svgUrl);
                            return;
                        }

                        context.fillStyle = '#ffffff';
                        context.fillRect(0, 0, width, height);
                        context.drawImage(image, 0, 0, width, height);

                        URL.revokeObjectURL(svgUrl);

                        canvas.toBlob((blob) => {
                            if (!blob) {
                                return;
                            }

                            const pngUrl = URL.createObjectURL(blob);
                            const link = document.createElement('a');
                            link.href = pngUrl;
                            link.download =
                                `${activeSlide.dataset.posterDownloadName || 'prayer-poster'}.png`;
                            document.body.appendChild(link);
                            link.click();
                            link.remove();
                            URL.revokeObjectURL(pngUrl);
                        }, 'image/png');
                    };

                    image.onerror = () => {
                        URL.revokeObjectURL(svgUrl);
                    };

                    image.src = svgUrl;
                });

                updateSlides();
                window.addEventListener('resize', syncStageHeight);
            })();
        </script>
    @endif

    @php($arrowIcon = '<svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" /></svg>')
    @php($starIcon = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="6" width="12" height="12" /><rect x="6" y="6" width="12" height="12" transform="rotate(45 12 12)" /></svg>')
    @php($featuredAnnouncement = $announcements->first())

    <section class="hx-section site-container mx-auto px-6 pb-12 pt-24">
        <p class="hx-watermark font-arabic" aria-hidden="true">أخبار</p>
        <div class="hx-head" data-hx-reveal>
            <p class="section-kicker">{{ __('ui.nav.announcements') }}</p>
            <h2 class="section-title">{{ __('ui.home.announcement_title') }}</h2>
            <div class="hx-ornament">{!! $starIcon !!}</div>
        </div>

        {{-- Two columns of the same shape: a card that fills the row's height,
             then its "See all" — so card edges and both links line up. --}}
        <div class="relative mt-14 grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="flex flex-col gap-6">
                @if ($featuredAnnouncement)
                    <article class="hx-feature hx-feature--fill hx-tilt" data-hx-tilt="3" data-hx-reveal>
                        <div class="hx-stars hx-feature__stars" aria-hidden="true"></div>
                        <div class="hx-render hx-feature__lantern" data-hx-parallax="18" aria-hidden="true">
                            <img src="{{ asset('images/home/lantern.webp') }}" alt="" width="320" height="320" loading="lazy">
                        </div>
                        <div class="relative">
                            <p class="hx-feature__date">
                                {{ $featuredAnnouncement->publish_date->translatedFormat('d F Y') }}
                            </p>
                            <h3 class="hx-feature__title">{{ $featuredAnnouncement->localized('title') }}</h3>
                            <p class="hx-feature__summary">{{ $featuredAnnouncement->localized('summary') }}</p>
                            <x-share-actions class="mt-7" :title="$featuredAnnouncement->localized('title')" :summary="$featuredAnnouncement->localized('summary')" :content="$featuredAnnouncement->localized('content')"
                                :url="route('announcements.index')" />
                        </div>
                    </article>

                    @if ($announcements->count() > 1)
                        <div class="grid gap-6 sm:grid-cols-2">
                            @foreach ($announcements->slice(1) as $announcement)
                                <article class="hx-mini hx-tilt" data-hx-tilt="4" data-hx-reveal style="--hx-delay: {{ $loop->index * 120 }}ms">
                                    <p class="hx-mini__date">{{ $announcement->publish_date->translatedFormat('d M Y') }}</p>
                                    <h3>{{ $announcement->localized('title') }}</h3>
                                    <p class="mt-2 text-sm leading-7">{{ $announcement->localized('summary') }}</p>
                                    <x-share-actions class="mt-5" :title="$announcement->localized('title')" :summary="$announcement->localized('summary')" :content="$announcement->localized('content')"
                                        :url="route('announcements.index')" />
                                </article>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="hx-empty">{{ __('ui.home.announcements_empty') }}</div>
                @endif
                <div>
                    <a href="{{ route('announcements.index') }}" class="hx-link">{{ __('ui.common.see_all') }} {!! $arrowIcon !!}</a>
                </div>
            </div>

            <div class="flex flex-col gap-6">
            <aside class="hx-timeline-panel flex-1" data-hx-reveal style="--hx-delay: 150ms">
                <p class="section-kicker">{{ __('ui.nav.notices') }}</p>
                <h3 class="hx-timeline-panel__title">{{ __('ui.home.notice_title') }}</h3>
                <ol class="hx-timeline">
                    @forelse ($notices as $notice)
                        <li class="hx-timeline__item">
                            <span class="hx-timeline__dot" aria-hidden="true">{!! $starIcon !!}</span>
                            <p class="hx-timeline__date">{{ $notice->publish_date->translatedFormat('d M Y') }}</p>
                            <h4>{{ $notice->localized('title') }}</h4>
                            <p class="mt-1.5 text-sm leading-7">{{ $notice->localized('summary') }}</p>
                            <x-share-actions class="mt-3" :title="$notice->localized('title')" :summary="$notice->localized('summary')" :content="$notice->localized('content')"
                                :url="route('notices.index')" />
                        </li>
                    @empty
                        <li class="hx-empty">{{ __('ui.home.notices_empty') }}</li>
                    @endforelse
                </ol>
            </aside>
                <div>
                    <a href="{{ route('notices.index') }}" class="hx-link">{{ __('ui.common.see_all') }} {!! $arrowIcon !!}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="hx-section site-container mx-auto px-6 py-20">
        <p class="hx-watermark font-arabic" aria-hidden="true">فعاليات</p>
        <div class="hx-head" data-hx-reveal>
            <div class="hx-render hx-head__render" data-hx-parallax="14" aria-hidden="true">
                <img src="{{ asset('images/home/calendar.webp') }}" alt="" width="320" height="320" loading="lazy">
            </div>
            <p class="section-kicker">{{ __('ui.nav.events') }}</p>
            <h2 class="section-title">{{ __('ui.home.events_title') }}</h2>
            <div class="hx-ornament">{!! $starIcon !!}</div>
        </div>
        <div class="relative mt-14 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($events as $event)
                <div data-hx-reveal style="--hx-delay: {{ $loop->index * 120 }}ms">
                    <article class="hx-event hx-tilt" data-hx-tilt="5">
                        <div class="hx-event__arch">
                            <div class="hx-stars hx-event__stars" aria-hidden="true"></div>
                            <p class="hx-event__weekday">{{ $event->starts_at->translatedFormat('l') }}</p>
                            <p class="hx-event__day">{{ $event->starts_at->format('d') }}</p>
                            <p class="hx-event__month">{{ $event->starts_at->translatedFormat('F Y') }}</p>
                            {{-- Midnight with no end time is an all-day date, such as an expected Eid. --}}
                            @unless ($event->starts_at->format('H:i') === '00:00' && ! $event->ends_at)
                                <span class="hx-event__time">{{ $event->starts_at->format('H:i') }}{{ $event->ends_at ? ' – ' . $event->ends_at->format('H:i') : '' }}</span>
                            @endunless
                        </div>
                        <div class="hx-event__body">
                            <h3>{{ $event->localized('title') }}</h3>
                            <p class="mt-3 text-sm leading-7">{{ $event->localized('summary') }}</p>
                            @if ($event->localized('location'))
                                <p class="hx-meta mt-4">
                                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="m9.69 18.933.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 0 0 .281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 1 0 3 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 0 0 2.273 1.765 11.842 11.842 0 0 0 .976.544l.062.029.018.008.006.003ZM10 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" clip-rule="evenodd" /></svg>
                                    {{ $event->localized('location') }}
                                </p>
                            @endif
                            <x-share-actions class="mt-auto pt-5" :title="$event->localized('title')" :summary="$event->localized('summary')" :content="$event->localized('content')"
                                :url="route('events.index')" />
                        </div>
                    </article>
                </div>
            @empty
                <div class="hx-empty col-span-full">{{ __('ui.home.events_empty') }}</div>
            @endforelse
        </div>
        <div class="mt-12 text-center" data-hx-reveal>
            <a href="{{ route('events.index') }}" class="hx-link">{{ __('ui.common.view_all_events') }} {!! $arrowIcon !!}</a>
        </div>
    </section>

    {{-- Blog: a lead story and the next few, in the house arch and gold ──── --}}
    @if ($blogPosts->isNotEmpty())
        @php($lead = $blogPosts->first())
        @php($blogDate = fn ($post) => ($post->published_at ?? $post->created_at)?->locale(app()->getLocale())->translatedFormat('j F Y'))
        <section class="hx-section site-container mx-auto px-6 py-20">
            <p class="hx-watermark font-arabic" aria-hidden="true">مقالات</p>
            <div class="hx-head" data-hx-reveal>
                <p class="section-kicker">{{ __('ui.home.blog_kicker') }}</p>
                <h2 class="section-title">{{ __('ui.home.blog_title') }}</h2>
                <div class="hx-ornament">{!! $starIcon !!}</div>
                <p class="hx-blog__lede">{{ __('ui.home.blog_lede') }}</p>
            </div>

            <div class="hx-blog relative mt-14 {{ $blogPosts->count() === 1 ? 'hx-blog--single' : '' }}">
                <a href="{{ route('blog.show', $lead) }}" class="hx-blog-lead hx-tilt" data-hx-tilt="3" data-hx-reveal>
                    <div class="hx-blog-lead__media">
                        @if ($lead->featured_image_url)
                            <img src="{{ $lead->featured_image_url }}" alt="" loading="lazy">
                        @else
                            <div class="hx-blog-cover" aria-hidden="true"><span>{!! $starIcon !!}</span></div>
                        @endif
                        <div class="hx-blog-lead__shade" aria-hidden="true"></div>
                    </div>
                    <div class="hx-blog-lead__body">
                        @if ($lead->category)
                            <span class="hx-blog-pill">{{ $lead->category->name }}</span>
                        @endif
                        <h3 class="hx-blog-lead__title">{{ $lead->title }}</h3>
                        @if ($lead->excerpt)
                            <p class="hx-blog-lead__excerpt">{{ $lead->excerpt }}</p>
                        @endif
                        <p class="hx-blog-meta">
                            <span>{{ $blogDate($lead) }}</span>
                            <span aria-hidden="true">·</span>
                            <span>{{ __('ui.home.blog_minutes', ['count' => $lead->reading_time_minutes ?: 1]) }}</span>
                        </p>
                        <span class="hx-blog-lead__cta">{{ __('ui.home.blog_read') }} {!! $arrowIcon !!}</span>
                    </div>
                </a>

                @if ($blogPosts->count() > 1)
                    <div class="hx-blog-list">
                        @foreach ($blogPosts->slice(1) as $post)
                            <a href="{{ route('blog.show', $post) }}" class="hx-blog-card" data-hx-reveal style="--hx-delay: {{ $loop->index * 120 }}ms">
                                <div class="hx-blog-card__thumb">
                                    @if ($post->featured_image_url)
                                        <img src="{{ $post->featured_image_url }}" alt="" loading="lazy">
                                    @else
                                        <div class="hx-blog-cover" aria-hidden="true"><span>{!! $starIcon !!}</span></div>
                                    @endif
                                </div>
                                <div class="hx-blog-card__body">
                                    @if ($post->category)
                                        <span class="hx-blog-card__cat">{{ $post->category->name }}</span>
                                    @endif
                                    <h3 class="hx-blog-card__title">{{ $post->title }}</h3>
                                    <p class="hx-blog-meta">
                                        <span>{{ $blogDate($post) }}</span>
                                        <span aria-hidden="true">·</span>
                                        <span>{{ __('ui.home.blog_minutes', ['count' => $post->reading_time_minutes ?: 1]) }}</span>
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-12 text-center" data-hx-reveal>
                <a href="{{ route('blog.index') }}" class="hx-link">{{ __('ui.home.blog_all') }} {!! $arrowIcon !!}</a>
            </div>
        </section>
    @endif

    <section class="hx-section site-container mx-auto px-6 py-20">
        <p class="hx-watermark font-arabic" aria-hidden="true">صور</p>
        <div class="hx-head" data-hx-reveal>
            <p class="section-kicker">{{ __('ui.nav.gallery') }}</p>
            <h2 class="section-title">{{ __('ui.home.gallery_title') }}</h2>
            <div class="hx-ornament">{!! $starIcon !!}</div>
        </div>
        @if ($gallery->isNotEmpty())
            <div class="hx-arches relative mt-14">
                @foreach ($gallery as $photo)
                    <figure class="hx-arch" data-hx-reveal style="--hx-delay: {{ ($loop->index % 3) * 120 }}ms">
                        <div class="hx-arch__window">
                            <img src="{{ $photo->resolved_image_url }}" alt="{{ $photo->localized('title') }}" loading="lazy">
                        </div>
                        <figcaption>
                            <p class="hx-arch__title">{{ $photo->localized('title') }}</p>
                            @if ($photo->localized('caption'))
                                <p class="hx-arch__caption">{{ $photo->localized('caption') }}</p>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @else
            <div class="hx-empty mt-14">{{ __('ui.home.gallery_empty') }}</div>
        @endif
        <div class="mt-12 text-center" data-hx-reveal>
            <a href="{{ route('gallery.index') }}" class="hx-link">{{ __('ui.common.open_gallery') }} {!! $arrowIcon !!}</a>
        </div>
    </section>

    @php($homeAddress = $siteSettings?->localized('address'))
    @php($mapEmbedUrl = $siteSettings?->map_embed_url ?: ($homeAddress ? 'https://www.google.com/maps?q=' . rawurlencode($homeAddress) . '&output=embed' : null))
    @php($mapLinkUrl = $siteSettings?->map_link ?: ($homeAddress ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($homeAddress) : null))
    @if ($mapEmbedUrl || $mapLinkUrl)
        <section class="site-container mx-auto px-6 py-14">
            <div class="hx-map {{ $mapEmbedUrl ? 'hx-map--embed' : '' }}" data-hx-reveal>
                @if ($mapEmbedUrl)
                    <iframe src="{{ $mapEmbedUrl }}" title="{{ $siteSettings?->localized('map_section_title') ?? __('ui.map.title') }}"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                @endif
                <div class="hx-map__card">
                    <div class="hx-render hx-map__pin" aria-hidden="true">
                        <img src="{{ asset('images/home/map-pin.webp') }}" alt="" width="320" height="320" loading="lazy">
                    </div>
                    <p class="section-kicker">{{ __('ui.home.location_kicker') }}</p>
                    <h2 class="section-title text-[2.1rem] md:text-[2.5rem]">{{ $siteSettings?->localized('map_section_title') ?? __('ui.map.title') }}</h2>
                    <p class="section-copy">{{ $siteSettings?->localized('map_section_text') ?? __('ui.map.copy') }}</p>
                    @if ($homeAddress)
                        <div class="hx-address">
                            <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="m9.69 18.933.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 0 0 .281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 1 0 3 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 0 0 2.273 1.765 11.842 11.842 0 0 0 .976.544l.062.029.018.008.006.003ZM10 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" clip-rule="evenodd" /></svg>
                            <span>{{ $homeAddress }}</span>
                        </div>
                    @endif
                    @if ($mapLinkUrl)
                        <div class="mt-6">
                            <a href="{{ $mapLinkUrl }}" target="_blank" rel="noopener noreferrer" class="hx-btn hx-btn--primary">{{ __('ui.common.open_in_maps') }} {!! $arrowIcon !!}</a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <section class="site-container mx-auto px-6 py-14">
        <div class="hx-panel hx-panel--gold-edge hx-donate" data-hx-reveal>
            <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <p class="section-kicker">{{ __('ui.donation.kicker') }}</p>
                    <h2 class="section-title">{{ $siteSettings?->localized('donation_section_title') ?? __('ui.donation.home_title') }}</h2>
                    <p class="section-copy">{{ $siteSettings?->localized('donation_section_text') ?? __('ui.donation.home_copy') }}</p>
                    <div class="hx-note mt-7">
                        <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" /></svg>
                        <p>{{ $siteSettings?->localized('donation_reference_notice') ?? __('ui.donation.reference_notice') }}</p>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('donate') }}" class="hx-btn hx-btn--primary">{{ __('ui.common.donation_details') }} {!! $arrowIcon !!}</a>
                        @if ($siteSettings?->donation_url)
                            <a href="{{ $siteSettings->donation_url }}" class="hx-btn hx-btn--gold">{{ __('ui.common.give_online') }}</a>
                        @endif
                    </div>
                </div>
                <div class="hx-donate__visual">
                    <div class="hx-render hx-donate__heart" data-hx-parallax="24" aria-hidden="true">
                        <img src="{{ asset('images/home/donate-heart.webp') }}" alt="" width="640" height="640" loading="lazy">
                    </div>
                    @if ($siteSettings?->resolved_donation_image_url)
                        <img src="{{ $siteSettings->resolved_donation_image_url }}" alt="{{ __('ui.donation.mosque_account') }}"
                            class="hx-donate__account relative z-[1]" loading="lazy">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="site-container mx-auto px-6 pb-20 pt-6">
        <div class="hx-panel hx-band" data-hx-reveal>
            <div class="flex flex-col gap-8 lg:flex-row lg:items-center">
                <div class="hx-render hx-band__render" data-hx-parallax="14" aria-hidden="true">
                    <img src="{{ asset('images/home/feedback.webp') }}" alt="" width="320" height="320" loading="lazy">
                </div>
                <div class="flex-1">
                    <p class="section-kicker">{{ __('ui.home.feedback_kicker') }}</p>
                    <h2 class="section-title text-[2.1rem] md:text-[2.6rem]">{{ __('ui.home.feedback_title') }}</h2>
                    <p class="section-copy">{{ __('ui.home.feedback_copy') }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('feedback.create') }}" class="hx-btn hx-btn--primary">{{ __('ui.home.give_feedback') }}</a>
                    @guest
                        <a href="{{ route('register') }}" class="hx-btn hx-btn--ghost">{{ __('ui.home.join_community') }}</a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
