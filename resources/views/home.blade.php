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

@section('content')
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

    <section class="home-hero relative overflow-hidden">
        @if ($page?->resolved_hero_image_url)
            <div class="home-hero__media" aria-hidden="true">
                <img src="{{ $page->resolved_hero_image_url }}" alt="" class="home-hero__image">
            </div>
        @endif
        <div class="site-container mx-auto grid gap-10 px-6 py-16 md:py-24 lg:grid-cols-[1.08fr_0.92fr] lg:items-stretch">
            <div class="reveal space-y-8">
                <div
                    class="inline-flex items-center gap-3 rounded-full border border-emerald-200 bg-white px-4 py-2 text-xs uppercase tracking-[0.35em] text-emerald-700 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 shadow-[0_0_18px_rgba(16,185,129,0.45)]"></span>
                    {{ $siteLocation }}
                </div>
                <div class="space-y-5">
                    <p class="font-arabic text-3xl text-emerald-700 md:text-4xl">السلام عليكم ورحمة الله وبركاته</p>
                    @if ($heroTagline)
                        <p class="max-w-2xl text-sm font-medium uppercase tracking-[0.32em] text-emerald-800/65">
                            {{ $heroTagline }}</p>
                    @endif
                    <h1 class="font-display max-w-4xl text-5xl font-semibold leading-tight md:text-7xl">
                        {{ $heroTitle }}</h1>
                    <p class="max-w-2xl text-lg leading-8 text-slate-600">
                        {{ $heroSubtitle }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ $page?->primary_cta_link ?? route('notices.index') }}"
                        class="rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:-translate-y-0.5 hover:bg-emerald-800">{{ $page?->localized('primary_cta_text') ?? __('ui.home.view_notices') }}</a>
                    <a href="{{ route('prayer.live') }}"
                        class="rounded-full border border-emerald-200 bg-white px-6 py-3 font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50">{{ __('ui.nav.prayer_times') }}</a>
                    <a href="{{ route('donate') }}"
                        class="rounded-full border border-amber-200 bg-amber-50 px-6 py-3 font-medium text-amber-900 transition hover:border-amber-300 hover:bg-amber-100">{{ __('ui.home.support_masjid') }}</a>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ($pageHighlights as $highlight)
                        <div class="glass-card p-5">
                            <p class="text-sm text-slate-600">{{ $highlight }}</p>
                        </div>
                    @endforeach
                </div>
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

    @if ($page?->localized('body'))
        <section class="site-container mx-auto px-6 py-8">
            <div class="glass-card p-8">
                <div
                    class="prose prose-slate max-w-none prose-headings:text-slate-900 prose-p:text-slate-600 prose-strong:text-slate-900 prose-a:text-emerald-700">
                    {!! $page->localized('body') !!}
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



    <section class="site-container mx-auto grid gap-8 px-6 py-10 lg:grid-cols-2">
        <div
            class="reveal rounded-[2rem] border border-emerald-900/10 bg-[linear-gradient(135deg,#ffffff,#fefce8)] p-8 shadow-[0_24px_70px_rgba(15,23,42,0.05)]">
            <div class="flex items-end justify-between">
                <div>
                    <p class="section-kicker">{{ __('ui.nav.announcements') }}</p>
                    <h2 class="section-title">{{ __('ui.home.announcement_title') }}</h2>
                </div>
                <a href="{{ route('announcements.index') }}"
                    class="text-sm text-emerald-700">{{ __('ui.common.see_all') }}</a>
            </div>
            <div class="mt-6 space-y-4">
                @forelse ($announcements as $announcement)
                    <article class="glass-card p-5">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-xl font-semibold">{{ $announcement->localized('title') }}</h3>
                            <span
                                class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $announcement->publish_date->format('d M') }}</span>
                        </div>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $announcement->localized('summary') }}</p>
                        <x-share-actions class="mt-4" :title="$announcement->localized('title')" :summary="$announcement->localized('summary')" :content="$announcement->localized('content')"
                            :url="route('announcements.index')" />
                    </article>
                @empty
                    <div class="glass-card p-5 text-slate-600">{{ __('ui.home.announcements_empty') }}</div>
                @endforelse
            </div>
        </div>
        <div
            class="reveal rounded-[2rem] border border-emerald-900/10 bg-[linear-gradient(135deg,#ffffff,#ecfdf5)] p-8 shadow-[0_24px_70px_rgba(15,23,42,0.05)]">
            <div class="flex items-end justify-between">
                <div>
                    <p class="section-kicker">{{ __('ui.nav.notices') }}</p>
                    <h2 class="section-title">{{ __('ui.home.notice_title') }}</h2>
                </div>
                <a href="{{ route('notices.index') }}"
                    class="text-sm text-emerald-700">{{ __('ui.common.see_all') }}</a>
            </div>
            <div class="mt-6 space-y-4">
                @forelse ($notices as $notice)
                    <article class="glass-card p-5">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-xl font-semibold">{{ $notice->localized('title') }}</h3>
                            <span
                                class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $notice->publish_date->format('d M') }}</span>
                        </div>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $notice->localized('summary') }}</p>
                        <x-share-actions class="mt-4" :title="$notice->localized('title')" :summary="$notice->localized('summary')" :content="$notice->localized('content')"
                            :url="route('notices.index')" />
                    </article>
                @empty
                    <div class="glass-card p-5 text-slate-600">{{ __('ui.home.notices_empty') }}</div>
                @endforelse
            </div>
        </div>
    </section>



    <section class="site-container mx-auto px-6 py-10">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="section-kicker">{{ __('ui.nav.events') }}</p>
                <h2 class="section-title">{{ __('ui.home.events_title') }}</h2>
            </div>
            <a href="{{ route('events.index') }}"
                class="text-sm text-emerald-700">{{ __('ui.common.view_all_events') }}</a>
        </div>
        <div class="mt-8 grid gap-5 lg:grid-cols-3">
            @forelse ($events as $event)
                <article class="reveal glass-card p-6">
                    <p class="text-xs uppercase tracking-[0.32em] text-emerald-700/50">
                        {{ $event->starts_at->format('d M Y') }}</p>
                    <h3 class="mt-4 text-2xl font-semibold">{{ $event->localized('title') }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $event->localized('summary') }}</p>
                    <x-share-actions class="mt-4" :title="$event->localized('title')" :summary="$event->localized('summary')" :content="$event->localized('content')"
                        :url="route('events.index')" />
                    <div class="mt-5 text-sm text-slate-500">
                        <p>{{ $event->starts_at->format('H:i') }}{{ $event->ends_at ? ' - ' . $event->ends_at->format('H:i') : '' }}
                        </p>
                        <p class="mt-1">{{ $event->localized('location') }}</p>
                    </div>
                </article>
            @empty
                <div class="glass-card col-span-full p-6 text-slate-600">{{ __('ui.home.events_empty') }}</div>
            @endforelse
        </div>
    </section>

    <section class="site-container mx-auto px-6 py-10">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="section-kicker">{{ __('ui.nav.gallery') }}</p>
                <h2 class="section-title">{{ __('ui.home.gallery_title') }}</h2>
            </div>
            <a href="{{ route('gallery.index') }}"
                class="text-sm text-emerald-700">{{ __('ui.common.open_gallery') }}</a>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($gallery as $photo)
                <figure class="reveal group overflow-hidden rounded-[2rem] border border-emerald-900/10 bg-white">
                    <img src="{{ $photo->resolved_image_url }}" alt="{{ $photo->localized('title') }}"
                        class="h-72 w-full object-cover transition duration-700 group-hover:scale-105">
                    <figcaption class="p-5">
                        <p class="text-xl font-semibold">{{ $photo->localized('title') }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ $photo->localized('caption') }}</p>
                    </figcaption>
                </figure>
            @empty
                <div class="glass-card col-span-full p-6 text-slate-600">{{ __('ui.home.gallery_empty') }}
                </div>
            @endforelse
        </div>
    </section>

    @if (
        ($siteSettings?->map_embed_url ?:
            ($siteSettings?->localized('address')
                ? 'https://www.google.com/maps?q=' . rawurlencode($siteSettings->localized('address')) . '&output=embed'
                : null)) ||
            ($siteSettings?->map_link ?:
                ($siteSettings?->localized('address')
                    ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($siteSettings->localized('address'))
                    : null)))
        <section class="site-container mx-auto px-6 py-10">
            <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                <div class="reveal">
                    <p class="section-kicker">{{ __('ui.home.location_kicker') }}</p>
                    <h2 class="section-title">{{ $siteSettings?->localized('map_section_title') ?? __('ui.map.title') }}
                    </h2>
                    <p class="section-copy">
                        {{ $siteSettings?->localized('map_section_text') ?? __('ui.map.copy') }}
                    </p>
                    @if ($siteSettings?->localized('address'))
                        <div
                            class="mt-6 rounded-[1.6rem] border border-emerald-900/10 bg-white p-5 text-sm leading-7 text-slate-600">
                            {{ $siteSettings->localized('address') }}
                        </div>
                    @endif
                    @if ($siteSettings?->map_link || $siteSettings?->localized('address'))
                        <div class="mt-6">
                            <a href="{{ $siteSettings?->map_link ?: 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($siteSettings?->localized('address') ?? '') }}"
                                target="_blank" rel="noopener noreferrer"
                                class="rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:-translate-y-0.5 hover:bg-emerald-800">{{ __('ui.common.open_in_maps') }}</a>
                        </div>
                    @endif
                </div>
                @if ($siteSettings?->map_embed_url || $siteSettings?->localized('address'))
                    <div
                        class="reveal overflow-hidden rounded-[2rem] border border-emerald-900/10 bg-white shadow-[0_24px_70px_rgba(15,23,42,0.08)]">
                        <iframe
                            src="{{ $siteSettings?->map_embed_url ?: 'https://www.google.com/maps?q=' . rawurlencode($siteSettings?->localized('address') ?? '') . '&output=embed' }}"
                            class="h-[420px] w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <section class="site-container mx-auto px-6 py-8">
        <div class="donation-home-card reveal">
            <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <p class="section-kicker">{{ __('ui.donation.kicker') }}</p>
                    <h2 class="section-title">
                        {{ $siteSettings?->localized('donation_section_title') ?? __('ui.donation.home_title') }}</h2>
                    <p class="section-copy">
                        {{ $siteSettings?->localized('donation_section_text') ?? __('ui.donation.home_copy') }}
                    </p>
                    <div class="mt-6 rounded-[1.6rem] border border-emerald-900/10 bg-white/70 p-5">
                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            {{ $siteSettings?->localized('donation_reference_notice') ?? __('ui.donation.reference_notice') }}
                        </p>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-4">
                        <a href="{{ route('donate') }}"
                            class="rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:-translate-y-0.5 hover:bg-emerald-800">{{ __('ui.common.donation_details') }}</a>
                        @if ($siteSettings?->donation_url)
                            <a href="{{ $siteSettings->donation_url }}"
                                class="rounded-full border border-emerald-200 bg-white px-6 py-3 font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50">{{ __('ui.common.give_online') }}</a>
                        @endif
                    </div>
                </div>
                @if ($siteSettings?->resolved_donation_image_url)
                    <div class="donation-home-card__visual">
                        <img src="{{ $siteSettings->resolved_donation_image_url }}"
                            alt="{{ __('ui.donation.mosque_account') }}"
                            class="w-full rounded-[2rem] border border-white/70 shadow-[0_24px_70px_rgba(15,23,42,0.15)]">
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ── Community Feedback CTA ────────────────────────────────────────────── --}}
    <section class="site-container mx-auto px-6 py-8">
        <div class="reveal rounded-[2rem] border border-emerald-900/10 bg-[linear-gradient(135deg,#f0fdf4,#ffffff)] p-8 shadow-[0_24px_70px_rgba(15,23,42,0.05)]">
            <div class="grid gap-8 lg:grid-cols-[1fr_auto] lg:items-center">
                <div>
                    <p class="section-kicker">Community Voice</p>
                    <h2 class="section-title">Share Your Feedback</h2>
                    <p class="section-copy">Help us improve! Whether it's about prayer times, events, facilities, or the website — your voice matters to us.</p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('feedback.create') }}"
                        class="rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:-translate-y-0.5 hover:bg-emerald-800">
                        Give Feedback
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                            class="rounded-full border border-emerald-200 bg-white px-6 py-3 font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50">
                            Join Community
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
@endsection
