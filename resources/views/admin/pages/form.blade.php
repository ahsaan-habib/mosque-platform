@php($title = $page->exists ? 'Edit Page' : 'New Page')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div>
            <p class="section-kicker">Pages</p>
            <h1 class="section-title">{{ $page->exists ? 'Edit page' : 'Create page' }}</h1>
        </div>
        @if ($page->exists)
            <a href="{{ $page->public_url }}" target="_blank" rel="noopener noreferrer" class="admin-button">View page</a>
        @endif
    </div>
    <form method="POST" enctype="multipart/form-data" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" class="admin-form-grid">
        @csrf
        @if($page->exists) @method('PUT') @endif
        <div><label class="form-label">Slug</label><input class="form-input" name="slug" value="{{ old('slug', $page->slug) }}"></div>
        <div><label class="form-label">Hero image URL</label><input class="form-input" name="hero_image" value="{{ old('hero_image', $page->hero_image) }}"></div>
        <div><label class="form-label">Or upload hero image</label><input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="hero_image_upload" accept="image/*"></div>
        @if ($page->resolved_hero_image_url)
            <div class="md:col-span-2 space-y-4">
                <img src="{{ $page->resolved_hero_image_url }}" alt="Current hero image" class="h-52 w-full rounded-[1.5rem] object-cover">
                <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remove_hero_image" value="1"> Remove current hero image (the homepage then uses its built-in mosque backdrop)</label>
            </div>
        @endif
        <div>
            <label class="form-label">Primary CTA link</label>
            <input class="form-input" name="primary_cta_link" value="{{ old('primary_cta_link', $page->primary_cta_link) }}">
            <p class="mt-2 text-xs leading-6 text-slate-500">This is the main hero button. Use a full URL like `https://...` or a site path like `/notices`.</p>
        </div>
        <div>
            <label class="form-label">Secondary CTA link</label>
            <input class="form-input" name="secondary_cta_link" value="{{ old('secondary_cta_link', $page->secondary_cta_link) }}">
            <p class="mt-2 text-xs leading-6 text-slate-500">This is an optional second button for regular pages. The homepage currently uses the primary CTA plus the live prayer screen button.</p>
        </div>
        <div class="md:col-span-2 locale-tabs" data-locale-tabs data-locale-tabs-default="fi">
            <div class="locale-tabs__header">
                <p class="locale-tabs__title">Content fields are split by language. Finnish is the default public version.</p>
                <div class="locale-tabs__actions">
                    <button type="button" class="locale-tabs__button" data-locale-tab-button="fi">Finnish (default)</button>
                    <button type="button" class="locale-tabs__button" data-locale-tab-button="en">English</button>
                </div>
            </div>
            <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="fi">
                <div><label class="form-label">Title (Finnish)</label><input class="form-input" name="title_fi" value="{{ old('title_fi', $page->title_fi ?? $page->title) }}" required></div>
                <div><label class="form-label">Hero title (Finnish)</label><input class="form-input" name="hero_title_fi" value="{{ old('hero_title_fi', $page->hero_title_fi ?? $page->hero_title) }}" required></div>
                <div class="md:col-span-2"><label class="form-label">Hero subtitle (Finnish)</label><input class="form-input" name="hero_subtitle_fi" value="{{ old('hero_subtitle_fi', $page->hero_subtitle_fi ?? $page->hero_subtitle) }}"></div>
                <div class="md:col-span-2"><label class="form-label">Excerpt (Finnish)</label><textarea class="form-input min-h-28" name="excerpt_fi">{{ old('excerpt_fi', $page->excerpt_fi ?? $page->excerpt) }}</textarea></div>
                <div><label class="form-label">Primary CTA text (Finnish)</label><input class="form-input" name="primary_cta_text_fi" value="{{ old('primary_cta_text_fi', $page->primary_cta_text_fi ?? $page->primary_cta_text) }}"></div>
                <div><label class="form-label">Secondary CTA text (Finnish)</label><input class="form-input" name="secondary_cta_text_fi" value="{{ old('secondary_cta_text_fi', $page->secondary_cta_text_fi ?? $page->secondary_cta_text) }}"></div>
                <div class="md:col-span-2"><label class="form-label">Highlights, one per line (Finnish)</label><textarea class="form-input min-h-32" name="highlights_fi">{{ old('highlights_fi', collect($page->highlights_fi ?? $page->highlights ?? [])->implode("\n")) }}</textarea></div>
                <x-admin.tiptap-editor
                    name="body_fi"
                    id="page-body-fi"
                    label="Body Editor (Finnish)"
                    :value="old('body_fi', $page->body_fi ?? $page->body)"
                />
            </div>
            <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="en">
                <div><label class="form-label">Title (English)</label><input class="form-input" name="title_en" value="{{ old('title_en', $page->title_en) }}"></div>
                <div><label class="form-label">Hero title (English)</label><input class="form-input" name="hero_title_en" value="{{ old('hero_title_en', $page->hero_title_en) }}"></div>
                <div class="md:col-span-2"><label class="form-label">Hero subtitle (English)</label><input class="form-input" name="hero_subtitle_en" value="{{ old('hero_subtitle_en', $page->hero_subtitle_en) }}"></div>
                <div class="md:col-span-2"><label class="form-label">Excerpt (English)</label><textarea class="form-input min-h-28" name="excerpt_en">{{ old('excerpt_en', $page->excerpt_en) }}</textarea></div>
                <div><label class="form-label">Primary CTA text (English)</label><input class="form-input" name="primary_cta_text_en" value="{{ old('primary_cta_text_en', $page->primary_cta_text_en) }}"></div>
                <div><label class="form-label">Secondary CTA text (English)</label><input class="form-input" name="secondary_cta_text_en" value="{{ old('secondary_cta_text_en', $page->secondary_cta_text_en) }}"></div>
                <div class="md:col-span-2"><label class="form-label">Highlights, one per line (English)</label><textarea class="form-input min-h-32" name="highlights_en">{{ old('highlights_en', collect($page->highlights_en ?? [])->implode("\n")) }}</textarea></div>
                <x-admin.tiptap-editor
                    name="body_en"
                    id="page-body-en"
                    label="Body Editor (English)"
                    :value="old('body_en', $page->body_en)"
                />
            </div>
        </div>
        <label class="flex items-center gap-3 text-sm text-slate-600 md:col-span-2"><input type="checkbox" name="is_home" value="1" @checked(old('is_home', $page->is_home))> Set as homepage</label>
        <div class="md:col-span-2 flex gap-3">
            <button class="admin-button">{{ $page->exists ? 'Save changes' : 'Create page' }}</button>
        </div>
    </form>
@endsection
