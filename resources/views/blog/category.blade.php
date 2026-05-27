@php($title = $category->name . ' — Blog')
@extends('layouts.app')

@section('content')

{{-- ══════════════════════════════════════════════════════════════════════════
     CATEGORY HERO  ·  Islamic geometric · Gold accents
══════════════════════════════════════════════════════════════════════════════ --}}
<section class="site-container mx-auto px-6 py-12">

    {{-- Back link --}}
    <a href="{{ route('blog.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-medium transition hover:gap-2.5 mb-7"
       style="color:#957a18;">
        ← All Articles
    </a>

    {{-- Category hero banner --}}
    <div class="blog-cat-hero px-8 py-10 md:px-14 md:py-14 mb-12">

        {{-- Gold radial glow --}}
        <div class="absolute inset-0 pointer-events-none"
             style="background:radial-gradient(ellipse 50% 60% at 20% 50%, rgba(201,162,39,.14) 0%, transparent 100%);"></div>

        {{-- Decorative star on right --}}
        <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none select-none" style="opacity:.1;">
            <svg viewBox="0 0 120 120" fill="#c9a227" class="w-28 h-28">
                <path d="M60 8l8.5 26H96l-22 16 8.5 26L60 60l-22.5 16 8.5-26-22-16h27.5z"/>
            </svg>
        </div>

        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-6">

            {{-- Category icon in a geometric frame --}}
            <div class="flex-shrink-0">
                <div class="relative inline-flex items-center justify-center w-20 h-20 text-4xl rounded-[1.2rem]"
                     style="background:rgba(201,162,39,.15); border:1px solid rgba(201,162,39,.3);">
                    {{ $category->icon }}
                    {{-- Corner accents --}}
                    <span class="absolute -top-1 -left-1 w-3 h-3 rounded-tl-lg"
                          style="border-top:2px solid #c9a227; border-left:2px solid #c9a227;"></span>
                    <span class="absolute -top-1 -right-1 w-3 h-3 rounded-tr-lg"
                          style="border-top:2px solid #c9a227; border-right:2px solid #c9a227;"></span>
                    <span class="absolute -bottom-1 -left-1 w-3 h-3 rounded-bl-lg"
                          style="border-bottom:2px solid #c9a227; border-left:2px solid #c9a227;"></span>
                    <span class="absolute -bottom-1 -right-1 w-3 h-3 rounded-br-lg"
                          style="border-bottom:2px solid #c9a227; border-right:2px solid #c9a227;"></span>
                </div>
            </div>

            <div>
                <p class="text-xs uppercase tracking-[.35em] mb-2 font-bold" style="color:rgba(201,162,39,.7);">
                    Category
                </p>
                <h1 class="text-white font-semibold" style="font-size:clamp(1.6rem,4vw,2.6rem); line-height:1.15;">
                    {{ $category->name }}
                </h1>
                @if ($category->description)
                    <p class="mt-2 max-w-xl text-sm leading-relaxed" style="color:rgba(255,255,255,.6);">
                        {{ $category->description }}
                    </p>
                @endif
                <div class="flex items-center gap-3 mt-4">
                    <span class="badge-islamic" style="background:rgba(201,162,39,.15); color:#e8c96a; border-color:rgba(201,162,39,.4);">
                        {{ $posts->total() }} {{ Str::plural('Article', $posts->total()) }}
                    </span>
                    @auth
                        <a href="{{ route('my-blog.create') }}"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold transition hover:opacity-80"
                           style="color:#e8c96a;">
                            + Write in this category
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Bottom arch wave --}}
        <div class="absolute bottom-0 left-0 right-0 pointer-events-none overflow-hidden" style="color:rgba(201,162,39,.06); line-height:0;">
            <svg viewBox="0 0 600 40" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                 class="w-full" preserveAspectRatio="none">
                <path d="M0,40 Q150,10 300,28 Q450,46 600,20 L600,40 Z"/>
            </svg>
        </div>
    </div>

    {{-- Posts or empty state --}}
    @if ($posts->isEmpty())
        <div class="rounded-[2rem] p-14 text-center" style="background:#fdf8ee; border:1px solid rgba(201,162,39,.15);">
            <div class="flex justify-center mb-4">
                <svg viewBox="0 0 40 40" fill="#c9a227" class="w-12 h-12" style="opacity:.3;">
                    <path d="M20 4l2.8 8.6H32l-7.4 5.4 2.8 8.6L20 21.4l-7.4 5.2 2.8-8.6L8 12.6h9.2z"/>
                </svg>
            </div>
            <p class="font-semibold text-slate-700">No articles in this category yet</p>
            <p class="mt-2 text-sm text-slate-400">Be the first to write about {{ $category->name }}.</p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="{{ route('blog.index') }}"
                   class="rounded-full px-5 py-2.5 text-sm font-medium transition hover:opacity-80"
                   style="background:rgba(201,162,39,.08); color:#957a18; border:1px solid rgba(201,162,39,.2);">
                    All Articles
                </a>
                @auth
                    <a href="{{ route('my-blog.create') }}"
                       class="rounded-full px-5 py-2.5 text-sm font-bold text-white transition hover:opacity-90"
                       style="background:linear-gradient(135deg,#0a3d2e,#047857);">
                        Write Article
                    </a>
                @endauth
            </div>
        </div>

    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <article class="blog-card-islamic reveal group flex flex-col">

                    {{-- Thumbnail or category color bar --}}
                    @if ($post->featured_image_url)
                        <a href="{{ route('blog.show', $post) }}"
                           class="block overflow-hidden" style="border-radius:1.5rem 1.5rem 0 0;">
                            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                                class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        </a>
                    @else
                        <a href="{{ route('blog.show', $post) }}" class="block"
                           style="height:3px; background:linear-gradient(90deg,{{ $category->color ?? '#0a3d2e' }},#c9a227);"></a>
                    @endif

                    <div class="flex flex-1 flex-col gap-3 p-6">

                        {{-- Featured badge --}}
                        @if ($post->is_featured)
                            <span class="badge-islamic self-start">✦ Featured</span>
                        @endif

                        <h3 class="text-[1.05rem] font-semibold leading-snug" style="color:#051a12;">
                            <a href="{{ route('blog.show', $post) }}" class="transition hover:text-emerald-700">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <p class="text-sm text-slate-500 leading-relaxed line-clamp-3 flex-1">{{ $post->excerpt }}</p>

                        <div class="flex items-center justify-between gap-3 pt-3"
                             style="border-top:1px solid rgba(201,162,39,.1);">
                            <div class="flex items-center gap-2">
                                <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                                    class="h-6 w-6 rounded-full object-cover">
                                <span class="text-xs text-slate-500 font-medium">{{ $post->user->name }}</span>
                            </div>
                            <span class="text-xs text-slate-400">{{ $post->published_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($posts->hasPages())
            <div class="mt-12">{{ $posts->links() }}</div>
        @endif

        {{-- Bottom CTA --}}
        <div class="mt-12 text-center">
            <a href="{{ route('blog.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold transition hover:gap-3"
               style="color:#957a18;">
                ← Browse all categories
            </a>
        </div>
    @endif
</section>

@endsection
