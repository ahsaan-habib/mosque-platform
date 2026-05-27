@php($title = 'Community Blog')
@extends('layouts.app')

@section('content')

{{-- ══════════════════════════════════════════════════════════════════════════
     BLOG HERO  ·  Deep mosque green · Islamic geometric lattice · Gold
══════════════════════════════════════════════════════════════════════════════ --}}
<section class="blog-hero" style="padding: 5.5rem 1.5rem 5rem;">

    {{-- Radial gold aura behind headline --}}
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(ellipse 65% 55% at 50% 35%, rgba(201,162,39,.13) 0%, transparent 100%);"></div>

    {{-- Content --}}
    <div class="relative z-10 site-container mx-auto text-center">

        {{-- ✦ Arabic Bismillah header ✦ --}}
        <p class="font-arabic mb-3" dir="rtl"
           style="font-size: 1.5rem; color: #c9a227; opacity: .85; text-shadow: 0 2px 16px rgba(201,162,39,.35); letter-spacing: .04em;">
            بِسْمِ ٱللَّٰهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ
        </p>

        {{-- Star ornament row --}}
        <div class="flex items-center justify-center gap-3 mb-5">
            <svg viewBox="0 0 16 16" fill="#c9a227" class="w-3 h-3" style="opacity:.5"><path d="M8 0l1.6 4.9H15l-4.1 3 1.6 4.9L8 10l-4.5 2.8 1.6-4.9L1 4.9h5.4z"/></svg>
            <span style="display:block; width:64px; height:1px; background:linear-gradient(90deg,transparent,rgba(201,162,39,.5),transparent);"></span>
            <svg viewBox="0 0 16 16" fill="#c9a227" class="w-5 h-5" style="opacity:.8"><path d="M8 0l1.6 4.9H15l-4.1 3 1.6 4.9L8 10l-4.5 2.8 1.6-4.9L1 4.9h5.4z"/></svg>
            <span style="display:block; width:64px; height:1px; background:linear-gradient(90deg,transparent,rgba(201,162,39,.5),transparent);"></span>
            <svg viewBox="0 0 16 16" fill="#c9a227" class="w-3 h-3" style="opacity:.5"><path d="M8 0l1.6 4.9H15l-4.1 3 1.6 4.9L8 10l-4.5 2.8 1.6-4.9L1 4.9h5.4z"/></svg>
        </div>

        <p style="font-size:.7rem; text-transform:uppercase; letter-spacing:.4em; color:rgba(201,162,39,.65); font-weight:600;">
            Community Blog
        </p>

        <h1 class="mt-3 font-semibold" style="font-size:clamp(2.3rem,5vw,4rem); line-height:1.1; color:white;">
            Stories, Insights &amp;<br class="hidden md:block">
            <span class="text-gold-shimmer">Reflections</span>
        </h1>

        <p class="mt-5 mx-auto max-w-xl" style="color:rgba(255,255,255,.6); line-height:1.8; font-size:1.02rem;">
            Articles written by our community — on faith, learning, events, and life.
            <a href="{{ route('register') }}" style="color:#e8c96a; text-decoration:underline; text-underline-offset:3px;" class="font-medium">Join us</a>
            to contribute your voice.
        </p>

        {{-- Search bar --}}
        <form method="GET" action="{{ route('blog.index') }}" class="mt-8 flex gap-2 max-w-lg mx-auto">
            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 pointer-events-none" fill="none"
                     stroke="rgba(201,162,39,.65)" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                <input type="search" name="q" value="{{ $search }}"
                    style="width:100%; padding:.9rem 1rem .9rem 2.7rem; border-radius:9999px;
                           background:rgba(255,255,255,.09); backdrop-filter:blur(8px);
                           border:1px solid rgba(201,162,39,.25); color:white; font-size:.9rem;
                           outline:none; transition:.2s;"
                    placeholder="Search the archive…" aria-label="Search blog"
                    onfocus="this.style.borderColor='rgba(201,162,39,.5)'; this.style.background='rgba(255,255,255,.13)'"
                    onblur="this.style.borderColor='rgba(201,162,39,.25)'; this.style.background='rgba(255,255,255,.09)'">
            </div>
            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <button type="submit"
                class="flex-shrink-0 rounded-full px-6 py-3 text-sm font-bold transition hover:opacity-90 hover:shadow-lg"
                style="background:linear-gradient(135deg,#e8c96a,#c9a227); color:#051a12;">
                Search
            </button>
        </form>
    </div>

    {{-- Mosque silhouette  --}}
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none select-none" style="color:rgba(201,162,39,.065);">
        <svg viewBox="0 0 1440 110" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
             class="w-full" preserveAspectRatio="xMidYMax slice">
            <!-- Left minaret -->
            <rect x="188" y="28" width="16" height="82"/>
            <polygon points="188,28 196,8 204,28"/>
            <rect x="185" y="58" width="22" height="8" rx="2"/>
            <rect x="185" y="75" width="22" height="6" rx="1"/>
            <!-- Left smaller dome -->
            <path d="M290,110 Q290,58 355,58 Q420,58 420,110 Z"/>
            <rect x="300" y="78" width="110" height="32"/>
            <!-- Main dome -->
            <path d="M540,110 Q540,4 720,4 Q900,4 900,110 Z"/>
            <!-- Crescent on main dome -->
            <path d="M718,24 A12,12 0 1,1 740,24 A8,8 0 1,0 718,24 Z" fill="rgba(201,162,39,.5)"/>
            <!-- Main arch entrance -->
            <rect x="655" y="68" width="130" height="42"/>
            <path d="M655,68 Q720,44 785,68 Z"/>
            <!-- Right smaller dome -->
            <path d="M1020,110 Q1020,58 1085,58 Q1150,58 1150,110 Z"/>
            <rect x="1030" y="78" width="110" height="32"/>
            <!-- Right minaret -->
            <rect x="1236" y="28" width="16" height="82"/>
            <polygon points="1236,28 1244,8 1252,28"/>
            <rect x="1233" y="58" width="22" height="8" rx="2"/>
            <rect x="1233" y="75" width="22" height="6" rx="1"/>
            <!-- Ground line -->
            <rect x="0" y="109" width="1440" height="1"/>
        </svg>
    </div>

    {{-- Wave to body --}}
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none" style="color:#f8fbf8;">
        <svg viewBox="0 0 1440 38" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
             class="w-full" preserveAspectRatio="none">
            <path d="M0,38 L0,22 Q360,2 720,22 Q1080,42 1440,22 L1440,38 Z"/>
        </svg>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════════
     FEATURED POST
══════════════════════════════════════════════════════════════════════════════ --}}
@if ($featured && !$search && !$categoryId)
<section class="site-container mx-auto px-6 pt-10 pb-4">

    <div class="gold-divider mb-8">✦ Featured Article ✦</div>

    <a href="{{ route('blog.show', $featured) }}" class="blog-featured-card group block">
        <div class="grid lg:grid-cols-[1fr_.9fr] lg:min-h-[420px]">

            {{-- Image panel --}}
            @if ($featured->featured_image_url)
                <div class="relative overflow-hidden lg:order-last" style="border-radius:0 2rem 2rem 0;">
                    <img src="{{ $featured->featured_image_url }}" alt="{{ $featured->title }}"
                        class="h-64 w-full object-cover lg:absolute lg:inset-0 lg:h-full transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0" style="background:linear-gradient(to left, transparent 60%, rgba(10,61,46,.25));"></div>
                </div>
            @else
                <div class="lg:order-last" style="background:linear-gradient(135deg,#0a3d2e,#c9a227); min-height:200px;"></div>
            @endif

            {{-- Text panel --}}
            <div class="relative flex flex-col justify-center gap-5 bg-white p-8 lg:p-12">

                {{-- Corner star ornament --}}
                <svg viewBox="0 0 32 32" fill="#c9a227" class="absolute top-5 right-5 w-10 h-10" style="opacity:.12">
                    <path d="M16 2l2.4 7.4H26l-6.2 4.5 2.4 7.4L16 17l-6.2 4.3 2.4-7.4L6 9.4h7.6z"/>
                </svg>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="badge-islamic">✦ Featured</span>
                    @if ($featured->category)
                        <span class="text-xs font-semibold" style="color:{{ $featured->category->color ?? '#0a3d2e' }};">
                            {{ $featured->category->icon }} {{ $featured->category->name }}
                        </span>
                    @endif
                </div>

                <h2 class="text-3xl lg:text-[2.1rem] font-semibold leading-tight transition group-hover:text-emerald-800" style="color:#051a12;">
                    {{ $featured->title }}
                </h2>

                <p class="text-slate-500 leading-relaxed line-clamp-3" style="font-size:.96rem;">
                    {{ $featured->excerpt }}
                </p>

                <div class="flex items-center gap-3 pt-4" style="border-top:1px solid rgba(201,162,39,.15);">
                    <img src="{{ $featured->user->avatar_url }}" alt="{{ $featured->user->name }}"
                        class="h-10 w-10 rounded-full object-cover"
                        style="border:2px solid rgba(201,162,39,.3);">
                    <div>
                        <p class="text-sm font-semibold" style="color:#0a3d2e;">{{ $featured->user->name }}</p>
                        <p class="text-xs text-slate-400">
                            {{ $featured->published_at->format('d M Y') }} · {{ $featured->reading_time }}
                        </p>
                    </div>
                    <span class="ml-auto inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-bold transition group-hover:gap-3"
                          style="background:rgba(201,162,39,.1); color:#957a18;">
                        Read Article <span class="transition-all group-hover:translate-x-0.5">→</span>
                    </span>
                </div>
            </div>
        </div>
    </a>
</section>
@endif

{{-- ══════════════════════════════════════════════════════════════════════════
     POSTS GRID + SIDEBAR
══════════════════════════════════════════════════════════════════════════════ --}}
<section class="site-container mx-auto px-6 pt-6 pb-20">

    {{-- Active filter banner --}}
    @if ($search || $categoryId)
        <div class="mb-8 flex flex-wrap items-center gap-3">
            <div class="gold-divider flex-1 text-xs" style="justify-content:flex-start;">
                @if ($search) Searching: <strong style="color:#051a12; margin-left:.3em;">"{{ $search }}"</strong> @endif
                @if ($categoryId && $search) &nbsp;in&nbsp; @endif
                @if ($categoryId) <strong style="color:#051a12;">{{ $categories->firstWhere('id', $categoryId)?->name }}</strong> @endif
                &nbsp;— {{ $posts->total() }} {{ Str::plural('article', $posts->total()) }}
            </div>
            <a href="{{ route('blog.index') }}"
               class="rounded-full px-3 py-1.5 text-xs font-semibold transition hover:opacity-80"
               style="background:rgba(201,162,39,.08); color:#957a18; border:1px solid rgba(201,162,39,.25);">
                ✕ Clear filters
            </a>
        </div>
    @else
        <div class="gold-divider mb-8">✦ All Articles ✦</div>
    @endif

    <div class="grid gap-10 lg:grid-cols-[1fr_290px]">

        {{-- ── Posts Grid ────────────────────────────────────────────── --}}
        <div>
            @if ($posts->isEmpty())
                <div class="rounded-[2rem] p-14 text-center" style="background:#fdf8ee; border:1px solid rgba(201,162,39,.15);">
                    <div class="text-5xl mb-4">📭</div>
                    <p class="font-semibold text-slate-700">No articles found</p>
                    <p class="mt-2 text-sm text-slate-400">Try a different search or browse all categories.</p>
                    <a href="{{ route('blog.index') }}"
                       class="mt-6 inline-block rounded-full px-6 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
                       style="background:linear-gradient(135deg,#0a3d2e,#047857);">Browse All</a>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($posts as $post)
                        <article class="blog-card-islamic reveal group flex flex-col">

                            {{-- Thumbnail or gradient accent bar --}}
                            @if ($post->featured_image_url)
                                <a href="{{ route('blog.show', $post) }}" class="block overflow-hidden"
                                   style="border-radius:1.5rem 1.5rem 0 0;">
                                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                                        class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                                </a>
                            @else
                                <a href="{{ route('blog.show', $post) }}" class="block"
                                   style="height:3px; background:linear-gradient(90deg,{{ $post->category?->color ?? '#0a3d2e' }},#c9a227);"></a>
                            @endif

                            <div class="flex flex-1 flex-col gap-3 p-6">

                                {{-- Badges --}}
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($post->is_featured)
                                        <span class="badge-islamic">✦ Featured</span>
                                    @endif
                                    @if ($post->category)
                                        <a href="{{ route('blog.category', $post->category) }}"
                                           class="text-xs font-semibold transition hover:opacity-75"
                                           style="color:{{ $post->category->color ?? '#0a3d2e' }};">
                                            {{ $post->category->icon }} {{ $post->category->name }}
                                        </a>
                                    @endif
                                </div>

                                <h3 class="text-[1.05rem] font-semibold leading-snug" style="color:#051a12;">
                                    <a href="{{ route('blog.show', $post) }}"
                                       class="transition hover:text-emerald-700">{{ $post->title }}</a>
                                </h3>

                                <p class="text-sm text-slate-500 leading-relaxed line-clamp-3 flex-1">{{ $post->excerpt }}</p>

                                <div class="flex items-center justify-between gap-3 pt-3"
                                     style="border-top:1px solid rgba(201,162,39,.1);">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                                            class="h-6 w-6 rounded-full object-cover">
                                        <span class="text-xs text-slate-500 font-medium">{{ $post->user->name }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-slate-400">
                                        <span>{{ $post->reading_time }}</span>
                                        @if ($post->comments_count > 0)
                                            <span style="color:rgba(201,162,39,.6);">·</span>
                                            <span>{{ $post->comments_count }} 💬</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="mt-12">{{ $posts->links() }}</div>
                @endif
            @endif
        </div>

        {{-- ── Sidebar ──────────────────────────────────────────────── --}}
        <aside class="space-y-5">

            {{-- Write / Join CTA --}}
            @auth
                <div class="blog-sidebar-cta p-7 relative z-10">
                    <p class="text-xs uppercase tracking-[.3em] mb-2.5" style="color:rgba(201,162,39,.7); font-weight:700;">Your Voice</p>
                    <h3 class="text-xl font-bold text-white mb-2">Write for the<br>Community</h3>
                    <p class="text-sm leading-relaxed mb-5" style="color:rgba(255,255,255,.58);">
                        Share your thoughts, stories, and reflections with the ummah.
                    </p>
                    <a href="{{ route('my-blog.create') }}"
                       class="inline-block rounded-full px-5 py-2.5 text-sm font-bold transition hover:opacity-90"
                       style="background:linear-gradient(135deg,#e8c96a,#c9a227); color:#051a12;">
                        Write an Article →
                    </a>
                </div>
                <a href="{{ route('my-blog.index') }}"
                   class="flex items-center gap-2.5 rounded-2xl px-5 py-4 text-sm font-medium transition hover:shadow-sm"
                   style="border:1px solid rgba(201,162,39,.18); background:rgba(201,162,39,.04); color:#0a3d2e;">
                    <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 opacity-50" style="flex-shrink:0;">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                    </svg>
                    My Articles
                </a>
            @else
                <div class="blog-sidebar-cta p-7 relative z-10">
                    <p class="text-xs uppercase tracking-[.3em] mb-2.5" style="color:rgba(201,162,39,.7); font-weight:700;">Join the Community</p>
                    <h3 class="text-xl font-bold text-white mb-2">Share Your Voice</h3>
                    <p class="text-sm leading-relaxed mb-5" style="color:rgba(255,255,255,.58);">
                        Create a free account to publish articles for the community.
                    </p>
                    <div class="flex gap-2">
                        <a href="{{ route('register') }}"
                           class="rounded-full px-4 py-2 text-sm font-bold transition hover:opacity-90"
                           style="background:linear-gradient(135deg,#e8c96a,#c9a227); color:#051a12;">
                            Register
                        </a>
                        <a href="{{ route('login') }}"
                           class="rounded-full border border-white/25 px-4 py-2 text-sm font-medium text-white hover:bg-white/10 transition">
                            Sign In
                        </a>
                    </div>
                </div>
            @endauth

            {{-- Categories --}}
            <div class="rounded-[1.5rem] p-6 bg-white" style="border:1px solid rgba(201,162,39,.15);">
                <div class="flex items-center gap-2 mb-4">
                    <svg viewBox="0 0 16 16" fill="#c9a227" class="w-3.5 h-3.5">
                        <path d="M8 1l1.4 4.3H15l-3.7 2.7 1.4 4.3L8 9.3l-4.7 3 1.4-4.3L1 5.3h5.6z"/>
                    </svg>
                    <p class="text-xs font-bold uppercase tracking-[.3em]" style="color:#0a3d2e;">Topics</p>
                </div>
                <div class="space-y-1">
                    <a href="{{ route('blog.index') }}"
                       class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium transition"
                       style="{{ !$categoryId ? 'background:linear-gradient(135deg,#0a3d2e,#047857); color:white;' : 'color:#374151;' }}"
                       @if(!$categoryId)@else onmouseover="this.style.background='#fdf8ee'" onmouseout="this.style.background=''"@endif>
                        <span>All Articles</span>
                        <span class="text-xs {{ !$categoryId ? 'opacity-70' : 'text-slate-400' }}">{{ $posts->total() }}</span>
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('blog.index', ['category' => $cat->id]) }}"
                           class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium transition"
                           style="{{ $categoryId == $cat->id ? 'background:linear-gradient(135deg,#0a3d2e,#047857); color:white;' : 'color:#374151;' }}"
                           @if ($categoryId != $cat->id) onmouseover="this.style.background='#fdf8ee'" onmouseout="this.style.background=''"@endif>
                            <span class="flex items-center gap-2">{{ $cat->icon }} {{ $cat->name }}</span>
                            <span class="text-xs {{ $categoryId == $cat->id ? 'opacity-70' : 'text-slate-400' }}">{{ $cat->posts_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Quranic verse ornament --}}
            <div class="rounded-[1.5rem] p-6 text-center"
                 style="background:linear-gradient(135deg,#fdf8ee,#f5edd0); border:1px solid rgba(201,162,39,.15);">
                <div class="flex justify-center mb-3">
                    <svg viewBox="0 0 40 40" fill="#c9a227" class="w-8 h-8" style="opacity:.5;">
                        <path d="M20 4l2.8 8.6H32l-7.4 5.4 2.8 8.6L20 21.4l-7.4 5.2 2.8-8.6L8 12.6h9.2z"/>
                    </svg>
                </div>
                <p class="font-arabic text-xl mb-2" dir="rtl" style="color:#0a3d2e; line-height:1.8;">
                    وَعَلَّمَكَ مَا لَمْ تَكُن تَعْلَمُ
                </p>
                <p class="text-xs text-slate-400 italic leading-relaxed">
                    "He taught you what you did not know"
                    <br><span class="text-[.68rem]">— Quran 4:113</span>
                </p>
            </div>

        </aside>
    </div>
</section>

@endsection
