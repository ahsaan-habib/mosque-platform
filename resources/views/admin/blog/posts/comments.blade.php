@php($title = 'Pending Comments')
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <a href="{{ route('admin.blog.posts.index') }}" class="text-sm text-emerald-700 hover:underline">← Blog Posts</a>
            <h1 class="section-title mt-1">Pending Comments</h1>
        </div>
    </div>

    @if ($comments->isEmpty())
        <div class="glass-card p-10 text-center text-slate-500">
            <p class="text-3xl mb-3">✅</p>
            <p class="font-medium">All comments are moderated.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($comments as $comment)
                <div class="glass-card p-6 flex gap-5 items-start">
                    <img src="{{ $comment->user?->avatar_url ?? 'https://www.gravatar.com/avatar/' . md5($comment->author_email ?? '') . '?d=mp&s=80' }}"
                        class="h-10 w-10 rounded-full object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="font-semibold text-sm">{{ $comment->author_name }}</span>
                            @if ($comment->author_email)
                                <span class="text-xs text-slate-400">{{ $comment->author_email }}</span>
                            @endif
                            <span class="text-xs text-slate-400">on</span>
                            <a href="{{ route('admin.blog.posts.show', $comment->post) }}" class="text-xs text-emerald-700 hover:underline font-medium">{{ Str::limit($comment->post->title, 50) }}</a>
                            <span class="text-xs text-slate-400 ml-auto">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $comment->content }}</p>
                        <div class="mt-3 flex gap-3">
                            <form method="POST" action="{{ route('admin.blog.comments.approve', $comment) }}">
                                @csrf
                                <button class="rounded-full bg-emerald-700 px-4 py-1.5 text-xs font-medium text-white hover:bg-emerald-800 transition">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.blog.comments.destroy', $comment) }}"
                                onsubmit="return confirm('Delete comment?')">
                                @csrf @method('DELETE')
                                <button class="rounded-full border border-rose-200 bg-rose-50 px-4 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-100 transition">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $comments->links() }}</div>
    @endif
</div>
@endsection
