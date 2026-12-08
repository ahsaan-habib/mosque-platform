@php($title = 'Prayer Posters')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div>
            <p class="section-kicker">Prayer Posters</p>
            <h1 class="section-title">Generate printable prayer timetable posters</h1>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.prayer-timings.index') }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-3 text-sm text-slate-700">Manage Prayer Data</a>
            <a href="{{ route('admin.prayer-posters.create') }}" class="admin-button">New poster template</a>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Date Range</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th class="admin-actions-cell"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($templates as $template)
                    <tr>
                        <td>{{ $template->name }}</td>
                        <td>{{ $template->start_date->format('d M Y') }} - {{ $template->end_date->format('d M Y') }}</td>
                        <td>{{ $template->title }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.prayer-posters.inline-publish', $template) }}" class="flex items-center gap-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_published" value="{{ $template->is_published ? '0' : '1' }}">
                                <span class="rounded-full px-3 py-1 text-xs font-medium {{ $template->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $template->is_published ? 'Published' : 'Draft' }}
                                </span>
                                <button type="submit" class="admin-inline-link">
                                    {{ $template->is_published ? 'Unpublish' : 'Publish' }}
                                </button>
                            </form>
                        </td>
                        <td class="admin-actions-cell">
                            <div class="flex flex-col items-end gap-2 xl:flex-row xl:gap-3">
                                <a href="{{ route('admin.prayer-posters.preview', $template) }}" class="admin-inline-link">Open Canvas</a>
                                {{-- Next month in one press: the wording, columns and
                                     colours come across, the dates move on a month. --}}
                                <form method="POST" action="{{ route('admin.prayer-posters.duplicate', $template) }}">
                                    @csrf
                                    <button type="submit" class="admin-inline-link"
                                        title="Create the next month's poster from this one — same title, columns and colours, no times">
                                        Copy to next month
                                    </button>
                                </form>
                                <a href="{{ route('admin.prayer-posters.create', ['copy_from' => $template->id]) }}"
                                    class="admin-inline-link"
                                    title="Start a new poster from this one and edit it before saving">
                                    Copy &amp; edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-500">No poster templates yet. Create one to export Ramadan or monthly prayer posters — after the first, each month can be copied from the one before it.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
