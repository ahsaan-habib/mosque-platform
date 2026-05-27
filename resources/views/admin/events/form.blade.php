@php($title = $event->exists ? 'Edit Event' : 'New Event')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header"><div><p class="section-kicker">Events</p><h1 class="section-title">{{ $event->exists ? 'Edit event' : 'Create event' }}</h1></div></div>
    <form method="POST" enctype="multipart/form-data" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="admin-form-grid">
        @csrf
        @if($event->exists) @method('PUT') @endif
        <div class="md:col-span-2 locale-tabs" data-locale-tabs data-locale-tabs-default="fi">
            <div class="locale-tabs__header">
                <p class="locale-tabs__title">Fill both language versions here. Finnish is required and used as fallback.</p>
                <div class="locale-tabs__actions">
                    <button type="button" class="locale-tabs__button" data-locale-tab-button="fi">Finnish (default)</button>
                    <button type="button" class="locale-tabs__button" data-locale-tab-button="en">English</button>
                </div>
            </div>
            <div class="locale-tabs__panel is-active md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="fi">
                <div class="md:col-span-2"><label class="form-label">Title (Finnish)</label><input class="form-input" name="title_fi" value="{{ old('title_fi', $event->title_fi ?? $event->title) }}" required></div>
                <div class="md:col-span-2"><label class="form-label">Summary (Finnish)</label><textarea class="form-input min-h-28" name="summary_fi" required>{{ old('summary_fi', $event->summary_fi ?? $event->summary) }}</textarea></div>
                <div class="md:col-span-2"><label class="form-label">Content (Finnish)</label><textarea class="form-input min-h-40" name="content_fi">{{ old('content_fi', $event->content_fi ?? $event->content) }}</textarea></div>
                <div><label class="form-label">Location (Finnish)</label><input class="form-input" name="location_fi" value="{{ old('location_fi', $event->location_fi ?? $event->location) }}"></div>
            </div>
            <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="en">
                <div class="md:col-span-2"><label class="form-label">Title (English)</label><input class="form-input" name="title_en" value="{{ old('title_en', $event->title_en) }}"></div>
                <div class="md:col-span-2"><label class="form-label">Summary (English)</label><textarea class="form-input min-h-28" name="summary_en">{{ old('summary_en', $event->summary_en) }}</textarea></div>
                <div class="md:col-span-2"><label class="form-label">Content (English)</label><textarea class="form-input min-h-40" name="content_en">{{ old('content_en', $event->content_en) }}</textarea></div>
                <div><label class="form-label">Location (English)</label><input class="form-input" name="location_en" value="{{ old('location_en', $event->location_en) }}"></div>
            </div>
        </div>
        <div class="md:col-span-2">
            <label class="form-label">Optional Event File</label>
            <input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="attachment">
            <p class="mt-2 text-xs leading-6 text-slate-500">Upload a flyer, PDF, registration form, or any supporting file for this event.</p>
            @if ($event->resolved_attachment_url)
                <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
                    <a href="{{ $event->resolved_attachment_url }}" target="_blank" rel="noopener noreferrer" class="admin-inline-link">{{ $event->attachment_name ?: 'View current file' }}</a>
                    <label class="flex items-center gap-2 text-slate-600"><input type="checkbox" name="remove_attachment" value="1"> Remove current file</label>
                </div>
            @endif
        </div>
        <div><label class="form-label">Starts at</label><input class="form-input" type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required></div>
        <div><label class="form-label">Ends at</label><input class="form-input" type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}"></div>
        <label class="flex items-center gap-3 text-sm text-slate-600"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $event->is_featured))> Featured</label>
        <label class="flex items-center gap-3 text-sm text-slate-600"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $event->exists ? $event->is_active : true))> Active</label>
        <div class="md:col-span-2 flex gap-3"><button class="admin-button">{{ $event->exists ? 'Save changes' : 'Create event' }}</button></div>
    </form>
@endsection
