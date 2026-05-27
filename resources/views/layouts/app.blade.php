<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
@php($siteName = $siteSettings?->localized('site_name') ?? 'Mosque Community Platform')
@php($faviconUrl = $siteSettings?->resolved_logo_url ?: asset('branding/mosque-logo.png'))
@php($faviconUrl = str_starts_with($faviconUrl, 'http://') || str_starts_with($faviconUrl, 'https://') ? $faviconUrl : url($faviconUrl))

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteName . (isset($title) ? ' | ' . $title : '') }}</title>

    {{-- SEO / Open Graph --}}
    <meta name="description"
        content="{{ $siteSettings?->localized('about_text') ?? 'Prayer times, community announcements, events, and more.' }}">
    <meta property="og:title" content="{{ $siteName . (isset($title) ? ' | ' . $title : '') }}">
    <meta property="og:description"
        content="{{ $siteSettings?->localized('about_text') ?? 'A welcoming mosque community platform.' }}">
    <meta property="og:image" content="{{ $faviconUrl }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary">

    {{-- PWA --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#065f46">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $siteName }}">

    {{-- Icons --}}
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700|amiri:400,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[var(--sand)] text-slate-900 antialiased">
    <div class="page-shell">
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>

        <header class="sticky top-0 z-40 border-b border-emerald-900/10 bg-white/80 backdrop-blur-xl">
            <div class="site-container mx-auto flex items-center justify-between gap-4 px-6 py-4">
                <a href="{{ route('home') }}" class="site-brand">
                    <span class="site-brand__logo-wrap">
                        <img src="{{ $siteSettings?->resolved_logo_url }}" alt="{{ $siteName }}"
                            class="site-brand__logo">
                    </span>
                    <span class="site-brand__text">
                        <span class="site-brand__name">{{ $siteName }}</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-3 text-sm lg:flex xl:gap-4">
                    <a class="nav-link" href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
                    <a class="nav-link" href="{{ route('prayer.live') }}">{{ __('ui.nav.prayer_times') }}</a>
                    <a class="nav-link" href="{{ route('notices.index') }}">{{ __('ui.nav.notices') }}</a>
                    <a class="nav-link" href="{{ route('announcements.index') }}">{{ __('ui.nav.announcements') }}</a>
                    <a class="nav-link" href="{{ route('events.index') }}">{{ __('ui.nav.events') }}</a>
                    <a class="nav-link" href="{{ route('gallery.index') }}">{{ __('ui.nav.gallery') }}</a>

                    {{-- More dropdown: Blog + Feedback --}}
                    <div class="relative group">
                        <button type="button"
                            class="nav-link flex items-center gap-1"
                            aria-haspopup="true">
                            More
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 opacity-50">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div class="absolute left-0 top-full mt-2 w-44 rounded-2xl border border-slate-200 bg-white shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ route('blog.index') }}"
                                class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 rounded-t-2xl transition">
                                ✍ Blog
                            </a>
                            <a href="{{ route('feedback.create') }}"
                                class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 rounded-b-2xl border-t border-slate-100 transition">
                                💬 Feedback
                            </a>
                        </div>
                    </div>

                    <a class="rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 font-medium text-emerald-800 transition hover:border-emerald-300 hover:bg-emerald-100"
                        href="{{ route('donate') }}">{{ __('ui.nav.donate') }}</a>

                    {{-- Notification bell --}}
                    <button type="button" id="notif-bell"
                        class="relative flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-300 hover:text-emerald-700"
                        aria-label="Notification settings" title="Prayer notification settings"
                        onclick="window.location.href='{{ auth()->check() ? route('profile.index') . '#notifications' : route('register') }}'">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path
                                d="M4.214 3.227a.75.75 0 0 0-1.156-.955 8.97 8.97 0 0 0-1.856 5.268.75.75 0 0 0 1.498.088A7.47 7.47 0 0 1 4.214 3.227ZM16.942 2.272a.75.75 0 0 0-1.157.955 7.47 7.47 0 0 1 1.514 4.401.75.75 0 1 0 1.498-.088 8.97 8.97 0 0 0-1.855-5.268ZM10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.94 32.94 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.933 32.933 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6Zm0 14.5a2 2 0 0 1-1.95-1.557 33.54 33.54 0 0 0 3.9 0A2 2 0 0 1 10 16.5Z" />
                        </svg>
                        <span id="notif-bell-dot"
                            class="absolute -top-0.5 -right-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500 shadow hidden"></span>
                    </button>

                    {{-- Auth: profile dropdown or sign in --}}
                    @auth
                        <div class="relative group">
                            <button
                                class="flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:border-emerald-300 hover:text-emerald-700"
                                aria-label="User menu" aria-haspopup="true">
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}"
                                    class="h-6 w-6 rounded-full object-cover">
                                <span class="max-w-[9rem] truncate">{{ auth()->user()->name }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                    class="h-4 w-4 opacity-50 flex-shrink-0">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>

                            {{-- Dropdown menu --}}
                            <div
                                class="absolute right-0 top-full mt-2 w-56 rounded-2xl border border-slate-200 bg-white shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                <a href="{{ route('profile.index') }}"
                                    class="block px-5 py-3 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 border-b border-slate-100 transition rounded-t-2xl">
                                    👤 My Profile
                                </a>
                                @if (auth()->user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block px-5 py-3 text-sm font-medium text-emerald-700 hover:bg-emerald-50 border-b border-slate-100 transition">
                                        ⚙ Admin Panel
                                    </a>
                                @endif
                                <div class="px-5 py-3 border-b border-slate-100">
                                    <x-language-switcher compact />
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full px-5 py-3 text-sm font-medium text-rose-600 hover:bg-rose-50 transition text-left rounded-b-2xl">
                                        🚪 Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-emerald-300 hover:text-emerald-700">
                            Sign In
                        </a>
                    @endauth
                </nav>

                <button type="button" class="mobile-menu-button lg:hidden" data-mobile-menu-toggle
                    aria-expanded="false" aria-controls="mobile-site-menu" aria-label="Open navigation menu">
                    <span></span><span></span><span></span>
                </button>
            </div>

            <div class="mobile-menu-backdrop lg:hidden" data-mobile-menu-backdrop hidden></div>
            <div id="mobile-site-menu" class="mobile-menu lg:hidden" data-mobile-menu hidden>
                <div class="mobile-menu__inner">
                    <x-language-switcher compact />
                    <a class="mobile-menu__link" href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
                    <a class="mobile-menu__link"
                        href="{{ route('prayer.live') }}">{{ __('ui.nav.prayer_times') }}</a>
                    <a class="mobile-menu__link" href="{{ route('notices.index') }}">{{ __('ui.nav.notices') }}</a>
                    <a class="mobile-menu__link"
                        href="{{ route('announcements.index') }}">{{ __('ui.nav.announcements') }}</a>
                    <a class="mobile-menu__link" href="{{ route('events.index') }}">{{ __('ui.nav.events') }}</a>
                    <a class="mobile-menu__link" href="{{ route('gallery.index') }}">{{ __('ui.nav.gallery') }}</a>
                    <a class="mobile-menu__link" href="{{ route('blog.index') }}">Blog</a>
                    <a class="mobile-menu__link" href="{{ route('feedback.create') }}">Feedback</a>
                    <a class="mobile-menu__link mobile-menu__link--donate"
                        href="{{ route('donate') }}">{{ __('ui.nav.donate') }}</a>
                    @auth
                        <a class="mobile-menu__link" href="{{ route('profile.index') }}">My Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="px-5 pt-2 pb-4">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-full border border-slate-200 px-4 py-3 text-sm text-slate-600 text-left">Sign
                                Out</button>
                        </form>
                    @else
                        <a class="mobile-menu__link" href="{{ route('login') }}">Sign In</a>
                        <a class="mobile-menu__link" href="{{ route('register') }}">Create Account</a>
                    @endauth
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-emerald-900/10 bg-white/80">
            <div class="site-container mx-auto grid gap-10 px-6 py-12 md:grid-cols-3">
                <div>
                    <div class="flex items-center gap-4">
                        <img src="{{ $siteSettings?->resolved_logo_url }}" alt="{{ $siteName }}"
                            class="h-14 w-14 rounded-full border border-emerald-900/10 bg-white p-2 object-contain">
                        <p class="font-display text-2xl">{{ $siteName }}</p>
                    </div>
                    <p class="mt-3 max-w-md text-sm text-slate-600">
                        {{ $siteSettings?->localized('about_text') ?? 'A welcoming masjid for prayer, remembrance, learning, and community connection.' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-emerald-900/50">{{ __('ui.footer.contact') }}
                    </p>
                    <p class="mt-3 text-sm text-slate-600">{{ $siteSettings?->localized('address') }}</p>
                    <p class="mt-2 text-sm text-slate-600">{{ $siteSettings?->contact_phone }}</p>
                    <p class="mt-2 text-sm text-slate-600">{{ $siteSettings?->contact_email }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-emerald-900/50">
                        {{ __('ui.footer.community_links') }}</p>
                    <div class="mt-3 flex flex-wrap gap-3">
                        <a href="{{ route('donate') }}"
                            class="rounded-full border border-emerald-900/10 bg-emerald-50 px-4 py-2 text-sm text-emerald-700 transition hover:border-emerald-400/40 hover:text-emerald-800">{{ __('ui.nav.donate') }}</a>
                        <a href="{{ route('feedback.create') }}"
                            class="rounded-full border border-emerald-900/10 bg-white px-4 py-2 text-sm text-slate-700 transition hover:border-emerald-400/40 hover:text-emerald-700">Feedback</a>
                        @auth
                            <a href="{{ route('profile.index') }}"
                                class="rounded-full border border-emerald-900/10 bg-white px-4 py-2 text-sm text-slate-700 transition hover:border-emerald-400/40 hover:text-emerald-700">My
                                Profile</a>
                        @else
                            <a href="{{ route('register') }}"
                                class="rounded-full border border-emerald-900/10 bg-white px-4 py-2 text-sm text-slate-700 transition hover:border-emerald-400/40 hover:text-emerald-700">Join
                                Community</a>
                        @endauth
                        @foreach ($siteSettings?->social_links ?? [] as $link)
                            <a href="{{ $link['url'] }}"
                                class="rounded-full border border-emerald-900/10 bg-white px-4 py-2 text-sm text-slate-700 transition hover:border-emerald-400/40 hover:text-emerald-700">{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="border-t border-emerald-900/5 px-6 py-4 text-center text-xs text-slate-400">
                Built with ❤ for the global Muslim community •
                <a href="{{ route('feedback.create') }}"
                    class="hover:text-emerald-600 underline underline-offset-2">Give Feedback</a>
            </div>
        </footer>
    </div>

    {{-- Service Worker + Notification Bell ──────────────────────────────────── --}}
    <script>
        (function() {
            // Register Service Worker
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js', {
                    scope: '/'
                }).catch(() => {});
            }

            // Notification bell indicator
            const bellDot = document.getElementById('notif-bell-dot');

            try {
                const prefs = JSON.parse(localStorage.getItem('mosque-notif-prefs') || 'null');
                if (prefs && prefs.enabled && Notification.permission === 'granted' && bellDot) {
                    bellDot.classList.remove('hidden');
                }
            } catch (e) {}

            // Auto-schedule today's prayers from page data (if available)
            const prayerWidget = document.querySelector('[data-prayer-widget]');

            if (prayerWidget && 'serviceWorker' in navigator) {
                try {
                    const prefs = JSON.parse(localStorage.getItem('mosque-notif-prefs') || 'null');

                    if (prefs && prefs.enabled && Notification.permission === 'granted') {
                        const prayers = JSON.parse(prayerWidget.dataset.prayers || '[]');
                        const date = prayerWidget.dataset.prayerDate;

                        // Map prayers to add a `key` field for matching against prefs
                        const keyMap = {
                            fajr: 'fajr',
                            sunrise: 'sunrise',
                            dhuhr: 'dhuhr',
                            jumuah: 'dhuhr',
                            asr: 'asr',
                            maghrib: 'maghrib',
                            isha: 'isha'
                        };

                        const namedPrayers = prayers.map(p => ({
                            ...p,
                            key: keyMap[p.name?.toLowerCase()] || p.name?.toLowerCase()
                        }));

                        navigator.serviceWorker.ready.then(reg => {
                            reg.active?.postMessage({
                                type: 'SCHEDULE_PRAYERS',
                                prefs,
                                prayers: namedPrayers,
                                date,
                            });
                        });
                    }
                } catch (e) {}
            }
        })();
    </script>

    <x-cookie-notice />
    <x-notification-prompt />
</body>

</html>
