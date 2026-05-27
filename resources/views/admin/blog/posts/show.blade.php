@php($title = 'Review Post — ' . $post->title)
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <a href="{{ route('admin.blog.posts.index') }}" class="text-sm text-emerald-700 hover:underline">← Blog Posts</a>
            <h1 class="section-title mt-1">{{ $post->title }}</h1>
        </div>
        <a href="{{ route('admin.blog.posts.edit', $post) }}" class="admin-button">✏ Edit Post</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">

        {{-- Post content --}}
        <div class="space-y-6">
            @if ($post->featured_image_url)
                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                    class="w-full max-h-72 object-cover rounded-[1.8rem]">
            @endif

            <div class="glass-card p-7">
                <div class="prose prose-slate max-w-none prose-headings:font-semibold">
                    {!! $post->content !!}
                </div>
            </div>

            {{-- Comments --}}
            <div class="glass-card p-7">
                <h2 class="text-lg font-semibold mb-5">
                    Comments
                    @php($pendingCount = $post->comments->where('is_approved', false)->count())
                    @if ($pendingCount > 0)
                        <span class="ml-2 inline-block rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">{{ $pendingCount }} pending</span>
                    @endif
                </h2>
                @forelse ($post->comments as $comment)
                    <div class="border-b border-slate-100 last:border-0 py-4 flex gap-4 items-start">
                        <img src="{{ $comment->user?->avatar_url ?? 'https://www.gravatar.com/avatar/' . md5($comment->author_email ?? '') . '?d=mp&s=60' }}"
                            class="h-8 w-8 rounded-full object-cover flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="font-medium text-sm">{{ $comment->author_name }}</span>
                                @if ($comment->author_email)
                                    <span class="text-xs text-slate-400">{{ $comment->author_email }}</span>
                                @endif
                                @if (!$comment->is_approved)
                                    <span class="inline-block rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">Pending</span>
                                @endif
                                <span class="text-xs text-slate-400 ml-auto">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-slate-600">{{ $comment->content }}</p>
                            <div class="mt-2 flex gap-3">
                                @if (!$comment->is_approved)
                                    <form method="POST" action="{{ route('admin.blog.comments.approve', $comment) }}">
                                        @csrf
                                        <button class="text-xs text-emerald-700 font-medium hover:underline">Approve</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.blog.comments.destroy', $comment) }}"
                                    onsubmit="return confirm('Delete this comment?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-rose-600 font-medium hover:underline">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No comments yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Sidebar: actions --}}
        <aside class="space-y-5">
            {{-- Post metadata --}}
            <div class="glass-card p-6 space-y-3 text-sm">
                <h2 class="font-semibold text-base">Post Details</h2>
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Author</p>
                    <div class="flex items-center gap-2">
                        <img src="{{ $post->user->avatar_url }}" class="h-6 w-6 rounded-full object-cover">
                        <p class="font-medium">{{ $post->user->name }}</p>
                    </div>
                </div>
                @if ($post->category)
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Category</p>
                        <p>{{ $post->category->icon }} {{ $post->category->name }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Status</p>
                    @php($colors = ['draft' => 'slate', 'pending' => 'amber', 'published' => 'emerald', 'rejected' => 'rose'])
                    <span class="inline-block rounded-full bg-{{ $colors[$post->status] ?? 'slate' }}-100 px-2.5 py-0.5 text-xs font-semibold text-{{ $colors[$post->status] ?? 'slate' }}-700">
                        {{ $post->status_label }}
                    </span>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Reading Time</p>
                    <p>{{ $post->reading_time }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Submitted</p>
                    <p>{{ $post->created_at->format('d M Y, H:i') }}</p>
                </div>
                @if ($post->published_at)
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Published</p>
                        <p>{{ $post->published_at->format('d M Y') }}</p>
                    </div>
                @endif
            </div>

            {{-- Actions --}}
            <div class="glass-card p-6 space-y-3">
                <h2 class="font-semibold text-base mb-3">Actions</h2>

                @if ($post->status !== 'published')
                    <form method="POST" action="{{ route('admin.blog.posts.update', $post) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="action" value="publish">
                        <button type="submit" class="w-full rounded-full bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-emerald-800 transition">
                            ✅ Publish Post
                        </button>
                    </form>
                @endif

                @if ($post->status === 'published')
                    <form method="POST" action="{{ route('admin.blog.posts.update', $post) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="action" value="draft">
                        <button type="submit" class="w-full rounded-full border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:border-slate-300 hover:bg-slate-50 transition">
                            Unpublish (to Draft)
                        </button>
                    </form>
                    <a href="{{ route('blog.show', $post) }}" target="_blank"
                        class="block text-center rounded-full border border-emerald-200 px-4 py-2.5 text-sm font-medium text-emerald-700 hover:bg-emerald-50 transition">
                        View Live Post ↗
                    </a>
                @endif

                {{-- Feature/unfeature --}}
                <form method="POST" action="{{ route('admin.blog.posts.update', $post) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="action" value="{{ $post->is_featured ? 'unfeature' : 'feature' }}">
                    <button type="submit"
                        class="w-full rounded-full border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm font-medium text-amber-700 hover:bg-amber-100 transition">
                        {{ $post->is_featured ? '★ Remove from Featured' : '☆ Mark as Featured' }}
                    </button>
                </form>

                {{-- Reject --}}
                @if ($post->status !== 'rejected')
                    <details class="group">
                        <summary class="cursor-pointer rounded-full border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-100 transition list-none text-center">
                            ✕ Reject Post
                        </summary>
                        <form method="POST" action="{{ route('admin.blog.posts.update', $post) }}" class="mt-3 space-y-3">
                            @csrf @method('PUT')
                            <input type="hidden" name="action" value="reject">
                            <textarea class="form-input text-sm" name="rejection_reason" rows="3"
                                placeholder="Reason for rejection (optional, shown to author)…"></textarea>
                            <button type="submit" class="w-full rounded-full bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700 transition">
                                Confirm Reject
                            </button>
                        </form>
                    </details>
                @endif
            </div>

            {{-- Delete --}}
            <div class="glass-card p-5">
                <form method="POST" action="{{ route('admin.blog.posts.destroy', $post) }}"
                    onsubmit="return confirm('Delete this post permanently?')">
                    @csrf @method('DELETE')
                    <button class="w-full rounded-full border border-rose-300 bg-rose-50 px-4 py-2.5 text-sm font-medium text-rose-700 hover:bg-rose-100 transition">
                        Delete Post
                    </button>
                </form>
            </div>
        </aside>
    </div>
</div>
@endsection
