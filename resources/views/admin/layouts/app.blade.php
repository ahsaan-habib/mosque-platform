<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ ($siteSettings?->localized('site_name', 'fi') ?? 'Mosque Admin') . (isset($title) ? ' | ' . $title : '') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[var(--admin-bg)] text-slate-900 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
            <aside class="border-r border-emerald-900/10 bg-white lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto p-6">
                <a href="{{ route('admin.dashboard') }}" class="block rounded-[1.8rem] border border-emerald-900/10 bg-emerald-50 p-5">
                    <p class="text-xs uppercase tracking-[0.35em] text-emerald-800/55">Admin Panel</p>
                    <h1 class="mt-2 text-xl font-semibold leading-tight">{{ $siteSettings?->localized('site_name', 'fi') ?? 'Mosque Platform' }}</h1>
                    <p class="mt-1 text-xs text-slate-500">{{ auth()->user()?->name }}</p>
                </a>

                {{-- On a phone the full menu pushed every page's content (and its
                     buttons) a whole screen down; below lg it folds behind a toggle. --}}
                <input type="checkbox" id="admin-menu-toggle" class="peer sr-only">
                <label for="admin-menu-toggle"
                    class="mt-4 flex cursor-pointer items-center justify-center gap-2 rounded-full border border-emerald-900/10 px-4 py-3 text-sm font-medium text-slate-700 lg:hidden">
                    ☰ Menu
                </label>

                <div class="hidden peer-checked:block lg:block">
                <nav class="mt-6 space-y-1 text-sm">
                    {{-- Dashboard --}}
                    <a class="admin-link" href="{{ route('admin.dashboard') }}">
                        <span class="admin-link__icon">⬛</span> Dashboard
                    </a>

                    {{-- Content --}}
                    <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400">Content</p>
                    <a class="admin-link" href="{{ route('admin.pages.index') }}">📄 Pages</a>
                    <a class="admin-link" href="{{ route('admin.notices.index') }}">📌 Notices</a>
                    <a class="admin-link" href="{{ route('admin.announcements.index') }}">📢 Announcements</a>
                    <a class="admin-link" href="{{ route('admin.events.index') }}">🗓 Events</a>
                    <a class="admin-link" href="{{ route('admin.gallery-photos.index') }}">🖼 Gallery</a>

                    {{-- Blog --}}
                    <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400">Blog</p>
                    <a class="admin-link" href="{{ route('admin.blog.posts.index') }}">
                        ✍ Posts
                        @php($pendingPosts = \App\Models\BlogPost::pending()->count())
                        @if ($pendingPosts > 0)
                            <span class="ml-auto inline-flex items-center justify-center h-5 min-w-[1.25rem] rounded-full bg-amber-500 px-1.5 text-xs font-bold text-white">{{ $pendingPosts }}</span>
                        @endif
                    </a>
                    <a class="admin-link" href="{{ route('admin.blog.categories.index') }}">🏷 Categories</a>
                    @php($pendingComments = \App\Models\BlogComment::pending()->count())
                    @if ($pendingComments > 0)
                        <a class="admin-link" href="{{ route('admin.blog.posts.comments') }}">
                            💬 Comments
                            <span class="ml-auto inline-flex items-center justify-center h-5 min-w-[1.25rem] rounded-full bg-amber-500 px-1.5 text-xs font-bold text-white">{{ $pendingComments }}</span>
                        </a>
                    @endif

                    {{-- Prayer --}}
                    <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400">Prayer</p>
                    <a class="admin-link" href="{{ route('admin.prayer-timings.index') }}">🕌 Prayer Timings</a>
                    <a class="admin-link" href="{{ route('admin.hijri-months.index') }}">🌙 Hijri Months</a>
                    <a class="admin-link" href="{{ route('admin.prayer-posters.index') }}">🖨 Prayer Posters</a>
                    <a class="admin-link" href="{{ route('admin.notifications.index') }}">🔔 Push Notifications</a>

                    {{-- Community --}}
                    <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400">Community</p>
                    <a class="admin-link" href="{{ route('admin.feedback.index') }}">
                        💬 Feedback
                        @php($unreviewedCount = \App\Models\Feedback::unreviewed()->count())
                        @if ($unreviewedCount > 0)
                            <span class="ml-auto inline-flex items-center justify-center h-5 min-w-[1.25rem] rounded-full bg-amber-500 px-1.5 text-xs font-bold text-white">{{ $unreviewedCount }}</span>
                        @endif
                    </a>
                    <a class="admin-link" href="{{ route('admin.users.index') }}">👥 Admins</a>

                    {{-- Settings --}}
                    <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400">Config</p>
                    <a class="admin-link" href="{{ route('admin.settings.edit') }}">⚙ Site Settings</a>
                    <a class="admin-link" href="{{ route('home') }}" target="_blank">🌐 View Website ↗</a>
                </nav>

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-6">
                    @csrf
                    <button class="w-full rounded-full border border-emerald-900/10 px-4 py-3 text-sm text-slate-700 transition hover:border-emerald-300 hover:text-emerald-800">
                        Sign Out
                    </button>
                </form>
                </div>
            </aside>

            <main class="p-6 md:p-10 min-w-0">
                @if (session('status'))
                    <div class="mb-6 rounded-2xl border border-emerald-300/30 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-rose-300/40 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                        <p class="font-semibold">Please fix the following before saving:</p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
        @includeIf('components.cookie-notice', [
            'context' => 'admin',
            'mode' => 'essential',
            'title' => 'Essential cookies for admin access',
            'message' => 'Admin pages use only essential cookies for secure sign-in and session continuity.',
            'details' => 'These cookies support authentication, CSRF protection, and session security. They are necessary for the admin service you request and are not used for advertising or analytics.',
            'dismissLabel' => 'Continue',
        ])
    </body>
</html>
