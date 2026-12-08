@php($title = 'Feedback')
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <p class="section-kicker">Community</p>
            <h1 class="section-title">User Feedback</h1>
            <p class="section-copy">Review and respond to community feedback and suggestions.</p>
        </div>
    </div>

    {{-- Stats ---------------------------------------------------------------- --}}
    <div class="grid gap-4 md:grid-cols-4">
        <div class="glass-card p-5">
            <p class="text-sm text-slate-500">Total</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700">{{ $counts['all'] }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-sm text-slate-500">Unreviewed</p>
            <p class="mt-2 text-3xl font-semibold text-amber-600">{{ $counts['unreviewed'] }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-sm text-slate-500">Reviewed</p>
            <p class="mt-2 text-3xl font-semibold text-slate-600">{{ $counts['reviewed'] }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-sm text-slate-500">Avg. Rating</p>
            <p class="mt-2 text-3xl font-semibold text-amber-500">{{ $avgRating ?: '—' }}
                @if ($avgRating)
                    <span class="text-base">★</span>
                @endif
            </p>
        </div>
    </div>

    {{-- Filters -------------------------------------------------------------- --}}
    <div class="flex flex-wrap items-center gap-3">
        @foreach (['all' => 'All', 'unreviewed' => 'Unreviewed', 'reviewed' => 'Reviewed'] as $key => $label)
            <a href="{{ request()->fullUrlWithQuery(['filter' => $key, 'page' => null]) }}"
                class="rounded-full border px-4 py-2 text-sm font-medium transition
                    {{ $filter === $key ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-emerald-300 hover:text-emerald-700' }}">
                {{ $label }}
                @if ($key !== 'all')
                    <span class="ml-1 opacity-70">({{ $counts[$key] }})</span>
                @endif
            </a>
        @endforeach

        <form method="GET" class="ml-auto">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <select name="category" onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600">
                <option value="">All Categories</option>
                @foreach (\App\Models\Feedback::$categories as $val => $label)
                    <option value="{{ $val }}" @selected(request('category') === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Table ---------------------------------------------------------------- --}}
    @if ($feedbacks->isEmpty())
        <div class="glass-card p-8 text-center text-slate-500">No feedback yet in this view.</div>
    @else
        <div class="glass-card overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50/60">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">From</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Category</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Rating</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Preview</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Date</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="admin-actions-cell px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($feedbacks as $fb)
                        <tr class="hover:bg-slate-50/60 transition {{ !$fb->is_reviewed ? 'bg-amber-50/30' : '' }}">
                            <td class="px-5 py-4">
                                <p class="font-medium">{{ $fb->name }}</p>
                                @if ($fb->email)
                                    <p class="text-xs text-slate-400">{{ $fb->email }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $fb->category_label }}</td>
                            <td class="px-5 py-4 text-amber-500 text-base">
                                {{ $fb->rating ? str_repeat('★', $fb->rating) : '—' }}
                            </td>
                            <td class="px-5 py-4 text-slate-600 max-w-xs">
                                <p class="truncate">{{ Str::limit($fb->message, 70) }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-400 whitespace-nowrap">
                                {{ $fb->created_at->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                @if ($fb->is_reviewed)
                                    <span class="inline-block rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Reviewed</span>
                                @else
                                    <span class="inline-block rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">New</span>
                                @endif
                            </td>
                            <td class="admin-actions-cell px-5 py-4">
                                <a href="{{ route('admin.feedback.show', $fb) }}"
                                    class="rounded-full border border-emerald-200 bg-white px-3 py-1.5 text-xs font-medium text-emerald-700 transition hover:border-emerald-300 hover:bg-emerald-50">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $feedbacks->links() }}
        </div>
    @endif
</div>
@endsection
