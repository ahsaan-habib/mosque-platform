@php($title = 'Blog Posts')
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <p class="section-kicker">Blog</p>
            <h1 class="section-title">Blog Posts</h1>
            <p class="section-copy">Review, approve, feature, and manage all community blog posts.</p>
        </div>
        <a href="{{ route('admin.blog.posts.create') }}" class="admin-button">✍ Create Post</a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-4 md:grid-cols-5">
        @foreach ([
            'all' => ['label' => 'Total', 'color' => 'emerald'],
            'pending' => ['label' => 'Pending', 'color' => 'amber'],
            'published' => ['label' => 'Published', 'color' => 'emerald'],
            'draft' => ['label' => 'Drafts', 'color' => 'slate'],
            'rejected' => ['label' => 'Rejected', 'color' => 'rose'],
        ] as $key => $meta)
            <div class="glass-card p-5 {{ $key === 'pending' && $counts[$key] > 0 ? 'border-amber-200 bg-amber-50/40' : '' }}">
                <p class="text-xs text-slate-500">{{ $meta['label'] }}</p>
                <p class="mt-2 text-3xl font-semibold text-{{ $meta['color'] }}-700">{{ $counts[$key] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3">
        @foreach (['all' => 'All', 'pending' => 'Pending Review', 'published' => 'Published', 'draft' => 'Drafts', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ request()->fullUrlWithQuery(['filter' => $key, 'page' => null]) }}"
                class="rounded-full border px-4 py-2 text-sm font-medium transition
                {{ $filter === $key ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-emerald-300 hover:text-emerald-700' }}">
                {{ $label }}
                @if ($key === 'pending' && $counts['pending'] > 0)
                    <span class="ml-1 inline-flex items-center justify-center h-4 min-w-[1rem] rounded-full bg-amber-500 px-1 text-[10px] font-bold text-white">{{ $counts['pending'] }}</span>
                @endif
            </a>
        @endforeach

        <form method="GET" class="ml-auto flex gap-2">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <input type="search" name="q" value="{{ request('q') }}"
                class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600 outline-none focus:border-emerald-300"
                placeholder="Search posts…">
            <button type="submit" class="rounded-full bg-emerald-700 px-4 py-2 text-sm text-white hover:bg-emerald-800">Search</button>
        </form>

        @if ($pendingComments > 0)
            <a href="{{ route('admin.blog.posts.comments') }}"
                class="rounded-full border border-amber-300 bg-amber-50 px-4 py-2 text-sm font-medium text-amber-700 hover:bg-amber-100 transition">
                💬 {{ $pendingComments }} pending comment{{ $pendingComments !== 1 ? 's' : '' }}
            </a>
        @endif
    </div>

    {{-- Posts table --}}
    @if ($posts->isEmpty())
        <div class="glass-card p-10 text-center text-slate-500">No posts found for this filter.</div>
    @else
        <div class="glass-card overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50/60">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-12"></th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Title</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Author</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Category</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Date</th>
                        <th class="admin-actions-cell px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($posts as $post)
                        @php($statusColors = ['draft' => 'slate', 'pending' => 'amber', 'published' => 'emerald', 'rejected' => 'rose'])
                        <tr class="hover:bg-slate-50/60 transition {{ $post->status === 'pending' ? 'bg-amber-50/20' : '' }}">
                            <td class="px-5 py-3">
                                @if ($post->featured_image_url)
                                    <img src="{{ $post->featured_image_url }}" class="h-10 w-14 rounded-lg object-cover">
                                @else
                                    <div class="h-10 w-14 rounded-lg flex items-center justify-center text-lg"
                                        style="background: {{ $post->category?->color ?? '#059669' }}22;">
                                        {{ $post->category?->icon ?? '📝' }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <p class="font-medium text-slate-900 max-w-xs truncate">{{ $post->title }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $post->reading_time }} · {{ $post->comments_count }} 💬</p>
                            </td>
                            <td class="px-5 py-3 text-slate-600">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $post->user->avatar_url }}" class="h-6 w-6 rounded-full object-cover">
                                    <span>{{ $post->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-slate-500 text-xs">
                                {{ $post->category ? $post->category->icon . ' ' . $post->category->name : '—' }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-block rounded-full bg-{{ $statusColors[$post->status] ?? 'slate' }}-100 px-2.5 py-0.5 text-xs font-semibold text-{{ $statusColors[$post->status] ?? 'slate' }}-700">
                                    {{ $post->status_label }}
                                </span>
                                @if ($post->is_featured)
                                    <span class="ml-1 inline-block rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">★</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-slate-400 whitespace-nowrap text-xs">
                                {{ ($post->published_at ?? $post->updated_at)->format('d M Y') }}
                            </td>
                            <td class="admin-actions-cell px-5 py-3">
                                <a href="{{ route('admin.blog.posts.show', $post) }}"
                                    class="rounded-full border border-emerald-200 bg-white px-3 py-1.5 text-xs font-medium text-emerald-700 hover:border-emerald-300 hover:bg-emerald-50 transition">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
