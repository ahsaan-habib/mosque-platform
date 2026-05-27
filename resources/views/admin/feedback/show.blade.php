@php($title = 'Feedback — ' . $feedback->name)
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <a href="{{ route('admin.feedback.index') }}" class="text-sm text-emerald-700 hover:underline">← Back to Feedback</a>
            <h1 class="section-title mt-2">Feedback from {{ $feedback->name }}</h1>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">

        {{-- Main: Message ─────────────────────────────────────────────────── --}}
        <div class="space-y-6">
            <div class="glass-card p-7">
                <div class="mb-5 flex flex-wrap items-center gap-3">
                    <span class="inline-block rounded-full border border-emerald-200 bg-emerald-50 px-4 py-1.5 text-sm font-semibold text-emerald-800">
                        {{ $feedback->category_label }}
                    </span>
                    @if ($feedback->rating)
                        <span class="text-amber-400 text-xl">{{ str_repeat('★', $feedback->rating) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $feedback->rating) }}</span></span>
                    @endif
                    @if (!$feedback->is_reviewed)
                        <span class="inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">New / Unreviewed</span>
                    @endif
                </div>

                <p class="text-base leading-7 text-slate-700 whitespace-pre-wrap">{{ $feedback->message }}</p>
            </div>

            {{-- Admin notes + mark reviewed ──────────────────────────────── --}}
            <div class="glass-card p-7">
                <h2 class="text-lg font-semibold mb-4">Admin Notes & Status</h2>
                <form method="POST" action="{{ route('admin.feedback.update', $feedback) }}" class="space-y-5">
                    @csrf @method('PUT')

                    <div>
                        <label class="form-label" for="admin_notes">Internal Notes</label>
                        <textarea id="admin_notes" class="form-input min-h-[110px]" name="admin_notes"
                            placeholder="Add notes visible only to admins…">{{ old('admin_notes', $feedback->admin_notes) }}</textarea>
                    </div>

                    <label class="flex items-center gap-3">
                        <input type="hidden" name="is_reviewed" value="0">
                        <input type="checkbox" name="is_reviewed" value="1"
                            class="h-4 w-4 rounded border-slate-300"
                            @checked($feedback->is_reviewed)>
                        <span class="text-sm font-medium">Mark as reviewed</span>
                    </label>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                            class="rounded-full bg-emerald-700 px-6 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Sidebar: Sender info ─────────────────────────────────────────── --}}
        <aside class="space-y-5">
            <div class="glass-card p-6 space-y-3 text-sm">
                <h2 class="font-semibold text-base mb-2">Sender Information</h2>
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Name</p>
                    <p class="font-medium">{{ $feedback->name }}</p>
                </div>
                @if ($feedback->email)
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Email</p>
                        <a href="mailto:{{ $feedback->email }}" class="text-emerald-700 hover:underline">{{ $feedback->email }}</a>
                    </div>
                @endif
                @if ($feedback->phone)
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Phone</p>
                        <p>{{ $feedback->phone }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Language</p>
                    <p>{{ strtoupper($feedback->locale) }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">Submitted</p>
                    <p>{{ $feedback->created_at->format('d M Y, H:i') }}</p>
                </div>
                @if ($feedback->ip_address)
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-0.5">IP Address</p>
                        <p class="font-mono text-xs">{{ $feedback->ip_address }}</p>
                    </div>
                @endif
            </div>

            {{-- Delete ─────────────────────────────────────────────────── --}}
            <div class="glass-card p-5">
                <form method="POST" action="{{ route('admin.feedback.destroy', $feedback) }}"
                    onsubmit="return confirm('Delete this feedback permanently?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="w-full rounded-full border border-rose-300 bg-rose-50 px-4 py-2.5 text-sm font-medium text-rose-700 transition hover:bg-rose-100">
                        Delete Feedback
                    </button>
                </form>
            </div>
        </aside>
    </div>
</div>
@endsection
