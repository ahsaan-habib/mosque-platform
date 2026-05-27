@php($title = 'My Articles')
@extends('layouts.app')

@section('content')
<section class="site-container mx-auto px-6 py-12">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between mb-8">
        <div class="reveal">
            <p class="section-kicker">My Blog</p>
            <h1 class="section-title">My Articles</h1>
            <p class="section-copy">Manage your published, pending, and draft articles.</p>
        </div>
        <a href="{{ route('my-blog.create') }}"
            class="inline-flex items-center gap-2 rounded-full bg-emerald-700 px-6 py-3 text-sm font-medium text-white transition hover:bg-emerald-800 hover:-translate-y-0.5 self-start">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
            Write Article
        </a>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-2xl border border-emerald-300/30 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4 mb-8">
        @foreach (['all' => ['label' => 'Total', 'color' => 'emerald'], 'draft' => ['label' => 'Drafts', 'color' => 'slate'], 'pending' => ['label' => 'In Review', 'color' => 'amber'], 'published' => ['label' => 'Published', 'color' => 'emerald']] as $key => $meta)
            <div class="glass-card p-5 {{ $key === 'pending' && $counts[$key] > 0 ? 'border-amber-200/60 bg-amber-50/30' : '' }}">
                <p class="text-xs text-slate-500">{{ $meta['label'] }}</p>
                <p class="mt-2 text-3xl font-semibold text-{{ $meta['color'] }}-700">{{ $counts[$key] }}</p>
            </div>
        @endforeach
    </div>

    @if ($posts->isEmpty())
        <div class="glass-card p-16 text-center">
            <p class="text-5xl mb-4">✍️</p>
            <p class="text-xl font-semibold text-slate-700">Start writing your first article</p>
            <p class="mt-2 text-sm text-slate-500 max-w-sm mx-auto">Share your knowledge, stories, and reflections with the community. Every voice matters.</p>
            <a href="{{ route('my-blog.create') }}"
                class="mt-6 inline-block rounded-full bg-emerald-700 px-6 py-3 text-sm font-medium text-white hover:bg-emerald-800">
                Write Your First Article
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($posts as $post)
                @php($statusColors = ['draft' => 'slate', 'pending' => 'amber', 'published' => 'emerald', 'rejected' => 'rose'])
                @php($statusColor = $statusColors[$post->status] ?? 'slate')
                <div class="glass-card p-5 flex flex-col gap-4 md:flex-row md:items-center">
                    @if ($post->featured_image_url)
                        <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                            class="h-16 w-24 flex-shrink-0 rounded-xl object-cover">
                    @else
                        <div class="h-16 w-24 flex-shrink-0 rounded-xl flex items-center justify-center text-2xl"
                            style="background: linear-gradient(135deg, {{ $post->category?->color ?? '#059669' }}22, {{ $post->category?->color ?? '#059669' }}11);">
                            {{ $post->category?->icon ?? '📝' }}
                        </div>
                    @endif

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="inline-block rounded-full bg-{{ $statusColor }}-100 px-2.5 py-0.5 text-xs font-semibold text-{{ $statusColor }}-700">
                                {{ $post->status_label }}
                            </span>
                            @if ($post->category)
                                <span class="text-xs text-slate-400">{{ $post->category->icon }} {{ $post->category->name }}</span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-slate-900 truncate">{{ $post->title }}</h3>
                        @if ($post->status === 'rejected' && $post->rejection_reason)
                            <p class="mt-1 text-xs text-rose-600">⚠ {{ $post->rejection_reason }}</p>
                        @endif
                        <p class="mt-1 text-xs text-slate-400">
                            Updated {{ $post->updated_at->diffForHumans() }}
                            @if ($post->status === 'published')
                                · Published {{ $post->published_at->format('d M Y') }}
                                @if ($post->comments_count > 0)
                                    · {{ $post->comments_count }} 💬
                                @endif
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-2 flex-shrink-0">
                        @if ($post->status === 'published')
                            <a href="{{ route('blog.show', $post) }}"
                                class="rounded-full border border-emerald-200 bg-white px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-50 transition">
                                View
                            </a>
                        @endif
                        <a href="{{ route('my-blog.edit', $post) }}"
                            class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 hover:border-emerald-300 hover:text-emerald-700 transition">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('my-blog.destroy', $post) }}"
                            onsubmit="return confirm('Delete this article permanently?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="rounded-full border border-rose-200 bg-white px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50 transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($posts->hasPages())
            <div class="mt-8">{{ $posts->links() }}</div>
        @endif
    @endif
</section>
@endsection
