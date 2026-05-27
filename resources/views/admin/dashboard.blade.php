@php($title = 'Dashboard')
@extends('admin.layouts.app')

@section('content')
<div class="space-y-8">
    <div>
        <p class="section-kicker">Dashboard</p>
        <h1 class="section-title">Control Center</h1>
        <p class="section-copy">Manage all content, blog posts, feedback, and community activity from one place.</p>
    </div>

    {{-- Stats grid --}}
    <div class="grid gap-4 grid-cols-2 md:grid-cols-3 xl:grid-cols-5">
        @foreach ($stats as $label => $value)
            @php($isBadge = in_array($label, ['Pending Posts', 'Feedback (New)']) && $value > 0)
            <div class="glass-card p-5 {{ $isBadge ? 'border border-amber-300/60 bg-amber-50/40' : '' }}">
                <p class="text-xs text-slate-500">{{ $label }}</p>
                <p class="mt-3 text-3xl font-semibold {{ $isBadge ? 'text-amber-600' : 'text-emerald-700' }}">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    {{-- Quick actions --}}
    <div>
        <h2 class="text-lg font-semibold text-slate-700 mb-4">Quick Actions</h2>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('admin.prayer-timings.index') }}" class="glass-card p-6 transition hover:border-emerald-300/60 hover:shadow-md group">
                <div class="text-2xl mb-3">🕌</div>
                <p class="font-semibold text-emerald-700 group-hover:underline">Prayer Timings →</p>
                <p class="mt-1 text-xs text-slate-500">Manage daily salat schedules.</p>
            </a>

            <a href="{{ route('admin.blog.posts.index', ['filter' => 'pending']) }}"
                class="glass-card p-6 transition hover:border-emerald-300/60 hover:shadow-md group {{ $pendingBlogPosts > 0 ? 'border-amber-200/60 bg-amber-50/20' : '' }}">
                <div class="text-2xl mb-3">✍</div>
                <p class="font-semibold {{ $pendingBlogPosts > 0 ? 'text-amber-600' : 'text-emerald-700' }} group-hover:underline">
                    Blog Review →
                    @if ($pendingBlogPosts > 0)
                        <span class="ml-1 inline-block rounded-full bg-amber-500 px-2 py-0.5 text-xs text-white font-bold">{{ $pendingBlogPosts }}</span>
                    @endif
                </p>
                <p class="mt-1 text-xs text-slate-500">Review and approve community posts.</p>
            </a>

            <a href="{{ route('admin.feedback.index') }}"
                class="glass-card p-6 transition hover:border-emerald-300/60 hover:shadow-md group {{ $unreviewedFeedback > 0 ? 'border-amber-200/60 bg-amber-50/20' : '' }}">
                <div class="text-2xl mb-3">💬</div>
                <p class="font-semibold {{ $unreviewedFeedback > 0 ? 'text-amber-600' : 'text-emerald-700' }} group-hover:underline">
                    Feedback →
                    @if ($unreviewedFeedback > 0)
                        <span class="ml-1 inline-block rounded-full bg-amber-500 px-2 py-0.5 text-xs text-white font-bold">{{ $unreviewedFeedback }}</span>
                    @endif
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    @if ($avgRating) Avg rating: {{ $avgRating }}★ @else Review community feedback. @endif
                </p>
            </a>

            <a href="{{ route('admin.announcements.create') }}" class="glass-card p-6 transition hover:border-emerald-300/60 hover:shadow-md group">
                <div class="text-2xl mb-3">📢</div>
                <p class="font-semibold text-emerald-700 group-hover:underline">New Announcement →</p>
                <p class="mt-1 text-xs text-slate-500">Post a community update.</p>
            </a>
        </div>
    </div>

    @if ($pendingComments > 0)
        <div class="rounded-2xl border border-amber-300/50 bg-amber-50/60 px-6 py-4 text-sm text-amber-800 flex items-center justify-between gap-4">
            <p>⚠ <strong>{{ $pendingComments }}</strong> blog comment{{ $pendingComments !== 1 ? 's' : '' }} awaiting moderation.</p>
            <a href="{{ route('admin.blog.posts.comments') }}" class="rounded-full border border-amber-300 bg-white px-4 py-2 text-xs font-medium text-amber-700 hover:bg-amber-50 transition">Review Now</a>
        </div>
    @endif
</div>
@endsection
