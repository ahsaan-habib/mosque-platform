@php($title = $announcement->exists ? 'Edit Announcement' : 'New Announcement')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header"><div><p class="section-kicker">Announcements</p><h1 class="section-title">{{ $announcement->exists ? 'Edit announcement' : 'Create announcement' }}</h1></div></div>
    <form method="POST" enctype="multipart/form-data" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="admin-form-grid">
        @csrf
        @if($announcement->exists) @method('PUT') @endif
        <div class="md:col-span-2 locale-tabs" data-locale-tabs data-locale-tabs-default="fi">
            <div class="locale-tabs__header">
                <p class="locale-tabs__title">Fill both language versions here. Finnish is required and used as fallback.</p>
                <div class="locale-tabs__actions">
                    <button type="button" class="locale-tabs__button" data-locale-tab-button="fi">Finnish (default)</button>
                    <button type="button" class="locale-tabs__button" data-locale-tab-button="en">English</button>
                </div>
            </div>
            <div class="locale-tabs__panel is-active" data-locale-tab-panel="fi">
                <div><label class="form-label">Title (Finnish)</label><input class="form-input" name="title_fi" value="{{ old('title_fi', $announcement->title_fi ?? $announcement->title) }}" required></div>
                <div><label class="form-label">Summary (Finnish)</label><textarea class="form-input min-h-28" name="summary_fi" required>{{ old('summary_fi', $announcement->summary_fi ?? $announcement->summary) }}</textarea></div>
                <div><label class="form-label">Content (Finnish)</label><textarea class="form-input min-h-40" name="content_fi">{{ old('content_fi', $announcement->content_fi ?? $announcement->content) }}</textarea></div>
            </div>
            <div class="locale-tabs__panel" data-locale-tab-panel="en">
                <div><label class="form-label">Title (English)</label><input class="form-input" name="title_en" value="{{ old('title_en', $announcement->title_en) }}"></div>
                <div><label class="form-label">Summary (English)</label><textarea class="form-input min-h-28" name="summary_en">{{ old('summary_en', $announcement->summary_en) }}</textarea></div>
                <div><label class="form-label">Content (English)</label><textarea class="form-input min-h-40" name="content_en">{{ old('content_en', $announcement->content_en) }}</textarea></div>
            </div>
        </div>
        <div class="md:col-span-2">
            <label class="form-label">Attachment</label>
            <input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="attachment">
            <p class="mt-2 text-xs leading-6 text-slate-500">Optional. Upload a PDF, document, image, or other supporting file.</p>
            @if ($announcement->resolved_attachment_url)
                <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
                    <a href="{{ $announcement->resolved_attachment_url }}" target="_blank" rel="noopener noreferrer" class="admin-inline-link">{{ $announcement->attachment_name ?: 'View current attachment' }}</a>
                    <label class="flex items-center gap-2 text-slate-600"><input type="checkbox" name="remove_attachment" value="1"> Remove current attachment</label>
                </div>
            @endif
        </div>
        <div><label class="form-label">Publish date</label><input class="form-input" type="date" name="publish_date" value="{{ old('publish_date', $announcement->publish_date?->format('Y-m-d')) }}" required></div>
        <label class="flex items-center gap-3 text-sm text-slate-600"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $announcement->is_featured))> Featured</label>
        <label class="flex items-center gap-3 text-sm text-slate-600"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $announcement->exists ? $announcement->is_active : true))> Active</label>
        <div class="md:col-span-2 flex gap-3"><button class="admin-button">{{ $announcement->exists ? 'Save changes' : 'Create announcement' }}</button></div>
    </form>
@endsection
