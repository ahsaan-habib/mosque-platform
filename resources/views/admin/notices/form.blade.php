@php($title = $notice->exists ? 'Edit Notice' : 'New Notice')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header"><div><p class="section-kicker">Notices</p><h1 class="section-title">{{ $notice->exists ? 'Edit notice' : 'Create notice' }}</h1></div></div>
    <form method="POST" enctype="multipart/form-data" action="{{ $notice->exists ? route('admin.notices.update', $notice) : route('admin.notices.store') }}" class="admin-form-grid">
        @csrf
        @if($notice->exists) @method('PUT') @endif
        <div class="md:col-span-2 locale-tabs" data-locale-tabs data-locale-tabs-default="fi">
            <div class="locale-tabs__header">
                <p class="locale-tabs__title">Fill both language versions here. Finnish is required and used as fallback.</p>
                <div class="locale-tabs__actions">
                    <button type="button" class="locale-tabs__button" data-locale-tab-button="fi">Finnish (default)</button>
                    <button type="button" class="locale-tabs__button" data-locale-tab-button="en">English</button>
                </div>
            </div>
            <div class="locale-tabs__panel is-active" data-locale-tab-panel="fi">
                <div><label class="form-label">Title (Finnish)</label><input class="form-input" name="title_fi" value="{{ old('title_fi', $notice->title_fi ?? $notice->title) }}" required></div>
                <div><label class="form-label">Summary (Finnish)</label><textarea class="form-input min-h-28" name="summary_fi" required>{{ old('summary_fi', $notice->summary_fi ?? $notice->summary) }}</textarea></div>
                <div><label class="form-label">Content (Finnish)</label><textarea class="form-input min-h-40" name="content_fi">{{ old('content_fi', $notice->content_fi ?? $notice->content) }}</textarea></div>
            </div>
            <div class="locale-tabs__panel" data-locale-tab-panel="en">
                <div><label class="form-label">Title (English)</label><input class="form-input" name="title_en" value="{{ old('title_en', $notice->title_en) }}"></div>
                <div><label class="form-label">Summary (English)</label><textarea class="form-input min-h-28" name="summary_en">{{ old('summary_en', $notice->summary_en) }}</textarea></div>
                <div><label class="form-label">Content (English)</label><textarea class="form-input min-h-40" name="content_en">{{ old('content_en', $notice->content_en) }}</textarea></div>
            </div>
        </div>
        <div class="md:col-span-2">
            <label class="form-label">Attachment</label>
            <input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="attachment">
            <p class="mt-2 text-xs leading-6 text-slate-500">Optional. Upload a PDF, document, image, or other supporting file.</p>
            @if ($notice->resolved_attachment_url)
                <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
                    <a href="{{ $notice->resolved_attachment_url }}" target="_blank" rel="noopener noreferrer" class="admin-inline-link">{{ $notice->attachment_name ?: 'View current attachment' }}</a>
                    <label class="flex items-center gap-2 text-slate-600"><input type="checkbox" name="remove_attachment" value="1"> Remove current attachment</label>
                </div>
            @endif
        </div>
        <div><label class="form-label">Publish date</label><input class="form-input" type="date" name="publish_date" value="{{ old('publish_date', $notice->publish_date?->format('Y-m-d')) }}" required></div>
        <div><label class="form-label">Expires at</label><input class="form-input" type="date" name="expires_at" value="{{ old('expires_at', $notice->expires_at?->format('Y-m-d')) }}"></div>
        <label class="flex items-center gap-3 text-sm text-slate-600"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $notice->is_featured))> Featured</label>
        <label class="flex items-center gap-3 text-sm text-slate-600"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $notice->exists ? $notice->is_active : true))> Active</label>
        <div class="md:col-span-2 flex gap-3"><button class="admin-button">{{ $notice->exists ? 'Save changes' : 'Create notice' }}</button></div>
    </form>
@endsection
