@php($title = $post->title)
@extends('layouts.app')

@section('content')

{{-- ══════════════════════════════════════════════════════════════════════════
     ARTICLE HEADER  ·  Dark green, Islamic geometric, gold accents
══════════════════════════════════════════════════════════════════════════════ --}}
<div class="blog-article-header" style="padding:3.5rem 1.5rem 5rem;">

    {{-- Radial gold highlight --}}
    <div class="absolute inset-0 pointer-events-none"
         style="background:radial-gradient(ellipse 60% 50% at 50% 0%, rgba(201,162,39,.12) 0%, transparent 100%);"></div>

    <div class="relative z-10 site-container mx-auto max-w-4xl">

        {{-- Breadcrumb --}}
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs" aria-label="Breadcrumb"
             style="color:rgba(255,255,255,.45);">
            <a href="{{ route('blog.index') }}" class="transition hover:text-white">Blog</a>
            @if ($post->category)
                <span style="color:rgba(201,162,39,.5);">›</span>
                <a href="{{ route('blog.category', $post->category) }}" class="transition hover:text-white">
                    {{ $post->category->name }}
                </a>
            @endif
            <span style="color:rgba(201,162,39,.5);">›</span>
            <span style="color:rgba(255,255,255,.65);">{{ Str::limit($post->title, 42) }}</span>
        </nav>

        {{-- Badges --}}
        <div class="flex flex-wrap items-center gap-3 mb-5">
            @if ($post->is_featured)
                <span class="badge-islamic">✦ Featured</span>
            @endif
            @if ($post->category)
                <a href="{{ route('blog.category', $post->category) }}"
                   class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold transition hover:opacity-80"
                   style="background:rgba(255,255,255,.12); color:rgba(255,255,255,.85); border:1px solid rgba(255,255,255,.18);">
                    {{ $post->category->icon }} {{ $post->category->name }}
                </a>
            @endif
            <span class="text-xs" style="color:rgba(201,162,39,.7);">{{ $post->reading_time }}</span>
        </div>

        {{-- Title --}}
        <h1 class="font-semibold text-white" style="font-size:clamp(1.8rem,4.5vw,3rem); line-height:1.15; max-width:42rem;">
            {{ $post->title }}
        </h1>

        {{-- Author row --}}
        <div class="mt-7 flex flex-wrap items-center gap-4 pt-5"
             style="border-top:1px solid rgba(201,162,39,.2);">
            <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                class="h-11 w-11 rounded-full object-cover flex-shrink-0"
                style="border:2px solid rgba(201,162,39,.4);">
            <div>
                <p class="text-sm font-semibold text-white">{{ $post->user->name }}</p>
                @if ($post->user->bio)
                    <p class="text-xs mt-0.5" style="color:rgba(255,255,255,.5);">{{ Str::limit($post->user->bio, 55) }}</p>
                @endif
            </div>
            <div class="ml-auto text-right text-xs" style="color:rgba(255,255,255,.5);">
                <p>{{ $post->published_at->format('d M Y') }}</p>
                <p class="mt-0.5">{{ $post->approvedComments->count() }} comment{{ $post->approvedComments->count() !== 1 ? 's' : '' }}</p>
            </div>
        </div>
    </div>

    {{-- Arch wave at bottom --}}
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none" style="color:#f8fbf8;">
        <svg viewBox="0 0 1440 50" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
             class="w-full" preserveAspectRatio="none">
            <path d="M0,50 L0,32 Q360,5 720,28 Q1080,50 1440,28 L1440,50 Z"/>
        </svg>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════════════
     ARTICLE BODY
══════════════════════════════════════════════════════════════════════════════ --}}
<article class="site-container mx-auto max-w-4xl px-6 pb-4">

    {{-- Featured image --}}
    @if ($post->featured_image_url)
        <div class="relative -mt-6 mb-10 overflow-hidden rounded-[1.8rem] shadow-[0_20px_60px_rgba(5,26,18,.15)]">
            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                class="w-full object-cover" style="max-height:480px;">
            {{-- Subtle gold glow at bottom of image --}}
            <div class="absolute bottom-0 left-0 right-0 h-16"
                 style="background:linear-gradient(transparent, rgba(253,248,238,.4));"></div>
        </div>
    @else
        <div class="h-6"></div>
    @endif

    {{-- Gold diamond divider --}}
    <div class="gold-divider mb-10"></div>

    {{-- Article content on parchment --}}
    <div class="relative">

        {{-- Subtle Islamic star watermark behind content --}}
        <div class="absolute top-6 right-0 pointer-events-none select-none" style="opacity:.04;">
            <svg viewBox="0 0 160 160" fill="#c9a227" class="w-40 h-40">
                <path d="M80 10l10 40H130l-32 24 12 40-30-22-30 22 12-40-32-24H70z"/>
            </svg>
        </div>

        <div class="prose-islamic prose prose-lg prose-slate max-w-none relative z-10
            prose-headings:font-semibold prose-headings:text-slate-900
            prose-h2:border-b prose-h2:border-[rgba(201,162,39,.2)] prose-h2:pb-2
            prose-p:text-slate-700 prose-p:leading-8
            prose-a:text-emerald-700 prose-a:no-underline hover:prose-a:underline
            prose-img:rounded-2xl prose-img:shadow-lg
            prose-strong:text-slate-900
            prose-code:text-emerald-800 prose-code:bg-emerald-50 prose-code:rounded prose-code:px-1">
            {!! $post->content !!}
        </div>
    </div>

    {{-- Gold divider --}}
    <div class="gold-divider mt-12 mb-10"></div>

    {{-- Share bar --}}
    <div class="blog-share-bar">
        <p class="font-semibold text-sm" style="color:#0a3d2e;">Enjoyed this? Share it with your community.</p>
        <x-share-actions :title="$post->title" :summary="$post->excerpt ?? ''" :url="route('blog.show', $post)" />
    </div>

    {{-- Author card --}}
    <div class="mt-8 rounded-[1.8rem] p-7 flex gap-5 items-center"
         style="background:linear-gradient(135deg,#fdf8ee,#f5edd0); border:1px solid rgba(201,162,39,.18);">
        <div class="relative flex-shrink-0">
            <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                class="h-16 w-16 rounded-full object-cover"
                style="border:3px solid rgba(201,162,39,.35);">
            {{-- Gold ring --}}
            <div class="absolute -inset-1 rounded-full" style="border:1px solid rgba(201,162,39,.2);"></div>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs uppercase tracking-[.3em] mb-1" style="color:rgba(201,162,39,.7); font-weight:700;">Written by</p>
            <p class="font-bold" style="color:#051a12;">{{ $post->user->name }}</p>
            @if ($post->user->bio)
                <p class="mt-1 text-sm text-slate-500 leading-relaxed">{{ $post->user->bio }}</p>
            @endif
        </div>
    </div>
</article>

{{-- ══════════════════════════════════════════════════════════════════════════
     COMMENTS
══════════════════════════════════════════════════════════════════════════════ --}}
@if ($post->allow_comments)
<section class="site-container mx-auto max-w-4xl px-6 pb-16">

    {{-- Section heading --}}
    <div class="gold-divider mb-8">✦ Discussion ✦</div>

    <h2 class="text-2xl font-semibold mb-8" style="color:#051a12;">
        Comments
        <span class="ml-2 text-base font-normal" style="color:rgba(201,162,39,.7);">
            ({{ $post->approvedComments->count() }})
        </span>
    </h2>

    {{-- Success / pending notice --}}
    @if (session('comment_status'))
        <div class="mb-6 rounded-[1.2rem] px-5 py-4 text-sm"
             style="background:#f0fdf4; border:1px solid rgba(16,185,129,.25); color:#065f46;">
            {{ session('comment_status') }}
        </div>
    @endif

    {{-- Comment form --}}
    <div class="rounded-[1.8rem] p-7 mb-10"
         style="background:white; border:1px solid rgba(201,162,39,.15); box-shadow:0 8px 30px rgba(5,26,18,.06);">
        <h3 class="text-lg font-semibold mb-5" style="color:#051a12;">Leave a comment</h3>

        @guest
            <p class="text-sm text-slate-500 mb-5">
                <a href="{{ route('login') }}" class="font-medium underline underline-offset-2" style="color:#0a3d2e;">Sign in</a>
                to comment, or post as a guest below.
            </p>
        @endguest

        <form method="POST" action="{{ route('blog.comments.store', $post) }}" class="space-y-4">
            @csrf

            @if ($errors->has('comment'))
                <div class="rounded-xl px-4 py-3 text-sm"
                     style="background:#fff1f2; border:1px solid rgba(225,29,72,.2); color:#be123c;">
                    {{ $errors->first('comment') }}
                </div>
            @endif

            @guest
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="form-label" for="c-name">Name <span style="color:#be123c;">*</span></label>
                        <input id="c-name" class="form-input" type="text" name="author_name"
                            value="{{ old('author_name') }}" required placeholder="Your name">
                    </div>
                    <div>
                        <label class="form-label" for="c-email">Email <span class="text-slate-400 font-normal">(optional)</span></label>
                        <input id="c-email" class="form-input" type="email" name="author_email"
                            value="{{ old('author_email') }}" placeholder="Not shown publicly">
                    </div>
                </div>
            @else
                <input type="hidden" name="author_name" value="{{ auth()->user()->name }}">
            @endguest

            <div>
                <label class="form-label" for="c-content">Comment <span style="color:#be123c;">*</span></label>
                <textarea id="c-content" class="form-input" name="content" required
                    style="min-height:100px;"
                    placeholder="Share your thoughts…">{{ old('content') }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="rounded-full px-7 py-2.5 text-sm font-bold text-white transition hover:opacity-90 hover:shadow-md"
                    style="background:linear-gradient(135deg,#0a3d2e,#047857);">
                    Post Comment
                </button>
            </div>
        </form>
    </div>

    {{-- Comments list --}}
    <div class="space-y-5">
        @forelse ($post->approvedComments as $comment)
            <div class="comment-card-islamic">
                <div class="flex items-start gap-4">
                    <img src="{{ $comment->user?->avatar_url ?? 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($comment->author_email ?? $comment->author_name))) . '?d=mp&s=80' }}"
                        alt="{{ $comment->author_name }}"
                        class="h-10 w-10 rounded-full object-cover flex-shrink-0"
                        style="border:2px solid rgba(201,162,39,.2);">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-baseline gap-2 mb-2">
                            <span class="font-semibold text-sm" style="color:#051a12;">{{ $comment->author_name }}</span>
                            <span class="text-xs text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $comment->content }}</p>
                    </div>
                </div>

                {{-- Threaded replies --}}
                @foreach ($comment->replies as $reply)
                    <div class="mt-4 ml-14 flex items-start gap-3 rounded-xl p-4"
                         style="background:rgba(255,255,255,.7); border:1px solid rgba(201,162,39,.1);">
                        <img src="{{ $reply->user?->avatar_url ?? 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($reply->author_email ?? $reply->author_name))) . '?d=mp&s=60' }}"
                            alt="{{ $reply->author_name }}"
                            class="h-8 w-8 rounded-full object-cover flex-shrink-0">
                        <div>
                            <div class="flex flex-wrap items-baseline gap-2 mb-1">
                                <span class="font-semibold text-xs" style="color:#051a12;">{{ $reply->author_name }}</span>
                                <span class="text-xs text-slate-400">{{ $reply->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-slate-600">{{ $reply->content }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="text-center py-10" style="color:rgba(201,162,39,.5);">
                <svg viewBox="0 0 40 40" fill="currentColor" class="w-10 h-10 mx-auto mb-3">
                    <path d="M20 4l2.8 8.6H32l-7.4 5.4 2.8 8.6L20 21.4l-7.4 5.2 2.8-8.6L8 12.6h9.2z"/>
                </svg>
                <p class="text-sm text-slate-400">No comments yet. Be the first to share your thoughts!</p>
            </div>
        @endforelse
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════════════════════════════════════
     RELATED ARTICLES
══════════════════════════════════════════════════════════════════════════════ --}}
@if ($related->isNotEmpty())
<section style="background:linear-gradient(180deg,#fdf8ee,#f8fbf8); border-top:1px solid rgba(201,162,39,.1);">
    <div class="site-container mx-auto px-6 py-14">

        <div class="gold-divider mb-8">✦ Related Articles ✦</div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($related as $rel)
                <article class="related-card-islamic group">
                    @if ($rel->featured_image_url)
                        <div class="overflow-hidden">
                            <img src="{{ $rel->featured_image_url }}" alt="{{ $rel->title }}"
                                class="h-44 w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                    @else
                        <div style="height:3px; background:linear-gradient(90deg,{{ $rel->category?->color ?? '#0a3d2e' }},#c9a227);"></div>
                    @endif
                    <div class="p-5">
                        @if ($rel->category)
                            <p class="text-xs font-semibold mb-2" style="color:{{ $rel->category->color ?? '#0a3d2e' }};">
                                {{ $rel->category->icon }} {{ $rel->category->name }}
                            </p>
                        @endif
                        <h3 class="font-semibold leading-snug transition group-hover:text-emerald-700" style="color:#051a12;">
                            <a href="{{ route('blog.show', $rel) }}">{{ $rel->title }}</a>
                        </h3>
                        <p class="mt-2 text-xs text-slate-400">
                            {{ $rel->published_at->format('d M Y') }} · {{ $rel->reading_time }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('blog.index') }}"
               class="inline-flex items-center gap-2 rounded-full px-7 py-3 text-sm font-bold transition hover:opacity-90"
               style="background:linear-gradient(135deg,#0a3d2e,#047857); color:white;">
                ← Browse All Articles
            </a>
        </div>
    </div>
</section>
@endif

@endsection
