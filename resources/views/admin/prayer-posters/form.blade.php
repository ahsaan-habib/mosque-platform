@php($title = $template->exists ? 'Edit Prayer Poster' : 'New Prayer Poster')
@php($storedColumns = collect(old('columns', $template->columns ?: \App\Support\PrayerPosterBuilder::defaultColumns()))->keyBy('key'))
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div>
            <p class="section-kicker">Prayer Posters</p>
            <h1 class="section-title">{{ $template->exists ? 'Edit poster template' : 'Create poster template' }}</h1>
        </div>
        @if ($template->exists)
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.prayer-posters.preview', $template) }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-3 text-sm text-slate-700">Open Canvas</a>
                <a href="{{ route('admin.prayer-posters.preview', $template) }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-3 text-sm text-slate-700">Open PNG / A4 Export</a>
            </div>
        @endif
    </div>

    @if (! $template->exists && ($copyableTemplates ?? collect())->isNotEmpty())
        {{-- Starting from last month beats a blank form with thirty fields in it.
             This is a GET, not part of the form below: choosing a source reloads
             the page prefilled, so nothing half-typed is silently overwritten by
             a later choice. --}}
        <form method="GET" action="{{ route('admin.prayer-posters.create') }}"
            class="mb-6 rounded-[1.8rem] border border-emerald-900/10 bg-emerald-50/40 p-6">
            <p class="section-kicker">Start from an existing poster</p>
            <h2 class="section-title text-2xl">Copy last month's setup</h2>
            <p class="mt-2 text-sm text-slate-600">
                Brings across the title, subtitle, location, footer, column choices and every colour.
                <strong>Prayer times and the date range are not copied</strong> — the dates move on a month
                and the times always come from the prayer timetable for whatever range you set.
            </p>

            <div class="mt-4 flex flex-wrap items-end gap-3">
                <div class="min-w-[18rem] flex-1">
                    <label class="form-label" for="copy_from">Copy from</label>
                    <select id="copy_from" name="copy_from" class="form-input">
                        <option value="">Start from scratch</option>
                        @foreach ($copyableTemplates as $option)
                            <option value="{{ $option->id }}" @selected(($copySource?->id ?? null) === $option->id)>
                                {{ $option->name }}
                                ({{ $option->start_date?->format('d M Y') }} – {{ $option->end_date?->format('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="admin-button">Load settings</button>
            </div>

            @if ($copySource)
                <p class="mt-4 rounded-2xl bg-white px-4 py-3 text-sm text-emerald-800">
                    Copied from <strong>{{ $copySource->name }}</strong>. Check the dates below, then save.
                </p>
            @endif
        </form>
    @endif

    <form method="POST" action="{{ $template->exists ? route('admin.prayer-posters.update', $template) : route('admin.prayer-posters.store') }}" class="space-y-6">
        @csrf
        @if($template->exists) @method('PUT') @endif
        @if (! $template->exists && ($copySource ?? null))
            {{-- The per-text colours and day-label options have no fields on this
                 form; this is how they survive the save. --}}
            <input type="hidden" name="copy_from" value="{{ $copySource->id }}">
        @endif

        <div class="admin-form-grid">
            <div>
                <label class="form-label">Template Name</label>
                <input class="form-input" name="name" value="{{ old('name', $template->name) }}" required>
            </div>
            <div>
                <label class="form-label">Main Title</label>
                <input class="form-input" name="title" value="{{ old('title', $template->title) }}" required>
            </div>
            <div>
                <label class="form-label">Subtitle</label>
                <input class="form-input" name="subtitle" value="{{ old('subtitle', $template->subtitle) }}">
            </div>
            <div>
                <label class="form-label">Location Text</label>
                <input class="form-input" name="location_text" value="{{ old('location_text', $template->location_text) }}" placeholder="Joensuu - Karelia">
            </div>
            <div>
                <label class="form-label">Date Text</label>
                <input class="form-input" name="date_text" value="{{ old('date_text', $template->date_text) }}" placeholder="2026. 03. 01">
            </div>
            <div>
                <label class="form-label">Footer Text</label>
                <input class="form-input" name="footer_text" value="{{ old('footer_text', $template->footer_text) }}" placeholder="Optional note at the bottom">
            </div>
            <div>
                <label class="form-label">Start Date</label>
                <input class="form-input" type="date" name="start_date" value="{{ old('start_date', $template->start_date?->format('Y-m-d')) }}" required>
            </div>
            <div>
                <label class="form-label">End Date</label>
                <input class="form-input" type="date" name="end_date" value="{{ old('end_date', $template->end_date?->format('Y-m-d')) }}" required>
            </div>
            <div>
                <label class="form-label">Header Background</label>
                <input class="form-input h-12" type="color" name="header_background_color" value="{{ old('header_background_color', $template->header_background_color ?: '#234034') }}">
            </div>
            <div>
                <label class="form-label">Header Text</label>
                <input class="form-input h-12" type="color" name="header_text_color" value="{{ old('header_text_color', $template->header_text_color ?: '#f8fafc') }}">
            </div>
            <div>
                <label class="form-label">Body Text</label>
                <input class="form-input h-12" type="color" name="body_text_color" value="{{ old('body_text_color', $template->body_text_color ?: '#1f2937') }}">
            </div>
            <div>
                <label class="form-label">Accent Text</label>
                <input class="form-input h-12" type="color" name="accent_text_color" value="{{ old('accent_text_color', $template->accent_text_color ?: '#b45309') }}">
            </div>
            <div>
                <label class="form-label">Border Color</label>
                <input class="form-input h-12" type="color" name="border_color" value="{{ old('border_color', $template->border_color ?: '#cbd5d1') }}">
            </div>
            <label class="flex items-center gap-3 text-sm text-slate-600">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $template->is_published))>
                Published on homepage
            </label>
        </div>

        <section class="rounded-[1.8rem] border border-emerald-900/10 bg-white p-6">
            <div class="mb-4">
                <p class="section-kicker">Columns</p>
                <h2 class="section-title text-2xl">Choose the poster columns and order</h2>
                <p class="mt-2 text-sm text-slate-600">Enable any mix of prayer columns plus Gregorian, Hijri, Jumuah, and special-note columns.</p>
            </div>

            <div class="space-y-4">
                @foreach ($availableColumns as $key => $details)
                    @php($column = $storedColumns->get($key, collect(\App\Support\PrayerPosterBuilder::defaultColumns())->keyBy('key')->get($key)))
                    <div class="grid gap-4 rounded-2xl border border-slate-200 p-4 md:grid-cols-[auto_1fr_140px_auto]">
                        <input type="hidden" name="columns[{{ $key }}][key]" value="{{ $key }}">
                        <label class="flex items-center gap-3 text-sm font-medium text-slate-800">
                            <input type="checkbox" name="columns[{{ $key }}][enabled]" value="1" @checked((bool) ($column['enabled'] ?? false))>
                            Show
                        </label>
                        <div>
                            <label class="form-label">Column Title</label>
                            <input class="form-input" name="columns[{{ $key }}][label]" value="{{ $column['label'] ?? $details['label'] }}">
                            <p class="mt-2 text-xs text-slate-500">{{ $details['description'] }}</p>
                        </div>
                        <div>
                            <label class="form-label">Order</label>
                            <input class="form-input" type="number" min="1" max="99" name="columns[{{ $key }}][order]" value="{{ $column['order'] ?? 99 }}">
                        </div>
                        <label class="flex items-center gap-3 self-center text-sm font-medium text-slate-800">
                            <input type="checkbox" name="columns[{{ $key }}][accent]" value="1" @checked((bool) ($column['accent'] ?? false))>
                            Accent
                        </label>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex flex-wrap gap-3">
            <button class="admin-button">{{ $template->exists ? 'Save poster template' : 'Create poster template' }}</button>
            @if ($template->exists)
                <a href="{{ route('admin.prayer-posters.preview', $template) }}" class="rounded-full border border-emerald-900/10 bg-white px-5 py-3 text-sm text-slate-700">Open Canvas</a>
            @endif
        </div>
    </form>

    @if ($template->exists)
        <div class="mt-10 space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="section-kicker">Live Preview</p>
                    <h2 class="section-title text-2xl">Current poster output</h2>
                </div>
                <a href="{{ route('admin.prayer-posters.preview', $template) }}" class="admin-inline-link">Open Canvas</a>
            </div>
            <div class="rounded-[1.8rem] border border-emerald-900/10 bg-white p-6 text-sm text-slate-600">Existing poster templates now use one dedicated canvas for editing, table changes, colors, preview, and export. Open the canvas to continue.</div>
        </div>
    @endif
@endsection
