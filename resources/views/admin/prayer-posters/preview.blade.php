@php($title = $template->name . ' Canvas')
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $template->name }} Canvas</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800|amiri:400,700|cormorant-garamond:500,600,700" rel="stylesheet" />
    <style>
        :root {
            color-scheme: light;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background:
                radial-gradient(circle at top left, rgba(16, 185, 129, 0.12), transparent 28%),
                linear-gradient(180deg, #f8fbf8 0%, #eef7f0 100%);
            font-family: 'Outfit', ui-sans-serif, system-ui, sans-serif;
            color: #0f172a;
        }

        .shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 420px minmax(0, 1fr);
        }

        .controls {
            position: sticky;
            top: 0;
            align-self: start;
            height: 100vh;
            overflow-y: auto;
            padding: 24px;
            border-right: 1px solid rgba(15, 23, 42, 0.1);
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(16px);
        }

        .canvas-side {
            padding: 24px;
        }

        /* A 420px side panel left a phone no room for the poster and pushed the
           page sideways; narrow screens stack the controls above the canvas. */
        @media (max-width: 899px) {
            .shell {
                grid-template-columns: minmax(0, 1fr);
            }

            .controls {
                position: static;
                height: auto;
                border-right: 0;
                border-bottom: 1px solid rgba(15, 23, 42, 0.1);
                padding: 16px;
            }

            .canvas-side {
                padding: 16px;
                overflow-x: auto;
            }
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .toolbar a,
        .toolbar button {
            border: 1px solid rgba(15, 23, 42, 0.12);
            background: white;
            color: #0f172a;
            padding: 10px 16px;
            border-radius: 999px;
            text-decoration: none;
            font: inherit;
            cursor: pointer;
        }

        .toolbar button.primary {
            background: #047857;
            color: white;
            border-color: #047857;
        }

        .panel {
            margin-bottom: 18px;
            padding: 18px;
            border: 1px solid rgba(15, 23, 42, 0.1);
            border-radius: 24px;
            background: white;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }

        .submit-panel {
            position: sticky;
            bottom: 12px;
            z-index: 5;
            border: 1px solid rgba(4, 120, 87, 0.16);
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
        }

        .submit-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .submit-actions button {
            border: 1px solid rgba(15, 23, 42, 0.12);
            background: white;
            color: #0f172a;
            padding: 10px 16px;
            border-radius: 999px;
            text-decoration: none;
            font: inherit;
            cursor: pointer;
        }

        .submit-actions button.primary {
            background: #047857;
            color: white;
            border-color: #047857;
        }

        .panel h2 {
            margin: 0 0 6px;
            font-size: 1.05rem;
        }

        .panel p {
            margin: 0 0 14px;
            font-size: 0.92rem;
            color: #64748b;
        }

        .grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid-single {
            display: grid;
            gap: 12px;
        }

        label {
            display: block;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            border: 1px solid rgba(15, 23, 42, 0.12);
            background: #fff;
            color: #0f172a;
            padding: 10px 12px;
            border-radius: 14px;
            font: inherit;
        }

        input[type="color"] {
            width: 100%;
            height: 44px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            border-radius: 14px;
            background: white;
            padding: 4px;
        }

        textarea {
            min-height: 84px;
            resize: vertical;
        }

        .columns-list {
            display: grid;
            gap: 10px;
        }

        .column-card {
            border: 1px solid rgba(15, 23, 42, 0.1);
            border-radius: 18px;
            padding: 12px;
            background: #f8fafc;
        }

        .column-card__row {
            display: grid;
            gap: 10px;
            grid-template-columns: auto 1fr 88px auto;
            align-items: end;
        }

        .check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0;
            text-transform: none;
            color: #0f172a;
        }

        .canvas-card {
            margin: 0 auto 18px;
            max-width: 1320px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 24px 80px rgba(15, 23, 42, 0.14);
            overflow: hidden;
        }

        .poster-frame {
            padding: 24px;
            overflow: auto;
            background: linear-gradient(180deg, rgba(238, 244, 239, 1), rgba(247, 250, 248, 1));
        }

        .poster-frame svg {
            display: block;
            width: min(100%, 1240px);
            height: auto;
            margin: 0 auto;
            background: white;
        }

        .table-wrap {
            overflow: auto;
        }

        .editor-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
            background: white;
        }

        .editor-table th,
        .editor-table td {
            border: 1px solid rgba(15, 23, 42, 0.12);
            padding: 10px;
            vertical-align: top;
        }

        .editor-table th {
            background: #f8fafc;
        }

        .editor-table input,
        .editor-table textarea {
            min-width: 90px;
        }

        .compact-day-editor {
            display: grid;
            gap: 8px;
            grid-template-columns: 58px 62px minmax(120px, 1fr) 62px;
            align-items: center;
        }

        .compact-day-editor input {
            min-width: 0;
            text-align: center;
        }

        .compact-day-editor input[dir="rtl"] {
            text-align: right;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm;
            }

            body {
                background: white;
                margin: 0 !important;
                padding: 0 !important;
            }

            .controls,
            .toolbar,
            .table-editor {
                display: none;
            }

            .shell {
                display: block;
            }

            .canvas-side {
                padding: 0;
            }

            .canvas-card {
                box-shadow: none;
                border-radius: 0;
                max-width: none;
                margin: 0 auto;
                background: transparent;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .poster-frame {
                padding: 0;
                background: white;
                overflow: hidden;
            }

            .poster-frame svg {
                width: 194mm;
                max-width: 194mm;
                height: auto;
                display: block;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('admin.prayer-posters.preview-update', $template) }}" id="poster-canvas-form">
        @csrf
        @method('PUT')
        <div class="shell">
            <aside class="controls">
                <div class="toolbar">
                    <a href="{{ route('admin.prayer-posters.index') }}">All Posters</a>
                    <button type="button" id="download-png-button" data-download-name="{{ str($template->name)->slug()->value() ?: 'prayer-poster' }}">Download PNG</button>
                    <button name="preview_action" value="apply">Apply To Preview</button>
                    <button class="primary" name="preview_action" value="save">Save Canvas</button>
                    <button type="button" onclick="window.print()">Print / Save PDF (A4)</button>
                </div>

                <section class="panel">
                    <h2>Canvas Setup</h2>
                    <p>One form controls poster settings, colors, visible columns, and table values.</p>
                    <div class="grid">
                        <div>
                            <label>Template Name</label>
                            <input type="text" name="name" value="{{ old('name', $template->name) }}" required>
                        </div>
                        <div>
                            <label>Date Caption</label>
                            <input type="text" name="date_text" value="{{ old('date_text', $template->date_text) }}">
                        </div>
                        <div>
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="{{ old('start_date', $template->start_date?->format('Y-m-d')) }}" required>
                        </div>
                        <div>
                            <label>End Date</label>
                            <input type="date" name="end_date" value="{{ old('end_date', $template->end_date?->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <label class="check">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $template->is_published))>
                            Published on homepage
                        </label>
                    </div>
                </section>

                <section class="panel">
                    <h2>Poster Text</h2>
                    <div class="grid-single">
                        <div>
                            <label>Title</label>
                            <input type="text" name="title" value="{{ old('title', $template->title) }}" required>
                        </div>
                        <div>
                            <label>Subtitle</label>
                            <input type="text" name="subtitle" value="{{ old('subtitle', $template->subtitle) }}">
                        </div>
                        <div>
                            <label>Location Text</label>
                            <input type="text" name="location_text" value="{{ old('location_text', $template->location_text) }}">
                        </div>
                        <div>
                            <label>Footer Text</label>
                            <textarea name="footer_text">{{ old('footer_text', $template->footer_text) }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <h2>Colors</h2>
                    <p>You can now color each main text block individually without leaving the canvas.</p>
                    <div class="grid">
                        <div>
                            <label>Header Background</label>
                            <input type="color" name="header_background_color" value="{{ old('header_background_color', $template->header_background_color) }}">
                        </div>
                        <div>
                            <label>Header Text</label>
                            <input type="color" name="header_text_color" value="{{ old('header_text_color', $template->header_text_color) }}">
                        </div>
                        <div>
                            <label>Body Text</label>
                            <input type="color" name="body_text_color" value="{{ old('body_text_color', $template->body_text_color) }}">
                        </div>
                        <div>
                            <label>Accent Text</label>
                            <input type="color" name="accent_text_color" value="{{ old('accent_text_color', $template->accent_text_color) }}">
                        </div>
                        <div>
                            <label>Border</label>
                            <input type="color" name="border_color" value="{{ old('border_color', $template->border_color) }}">
                        </div>
                        <div>
                            <label>Title Color</label>
                            <input type="color" name="text_colors[title]" value="{{ old('text_colors.title', $textColors['title']) }}">
                        </div>
                        <div>
                            <label>Subtitle Color</label>
                            <input type="color" name="text_colors[subtitle]" value="{{ old('text_colors.subtitle', $textColors['subtitle']) }}">
                        </div>
                        <div>
                            <label>Location Color</label>
                            <input type="color" name="text_colors[location_text]" value="{{ old('text_colors.location_text', $textColors['location_text']) }}">
                        </div>
                        <div>
                            <label>Date Color</label>
                            <input type="color" name="text_colors[date_text]" value="{{ old('text_colors.date_text', $textColors['date_text']) }}">
                        </div>
                        <div>
                            <label>Footer Color</label>
                            <input type="color" name="text_colors[footer_text]" value="{{ old('text_colors.footer_text', $textColors['footer_text']) }}">
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <h2>Columns</h2>
                    <p>Show only the columns you need and rename them here instead of in a separate editor.</p>
                    <div class="columns-list">
                        @foreach (collect(old('columns', $editableColumns))->values() as $index => $column)
                            @php($details = $availableColumns[$column['key']] ?? null)
                            <div class="column-card">
                                <input type="hidden" name="columns[{{ $index }}][key]" value="{{ $column['key'] }}">
                                <div class="column-card__row">
                                    <label class="check"><input type="checkbox" name="columns[{{ $index }}][enabled]" value="1" @checked((bool) ($column['enabled'] ?? false))> Show</label>
                                    <div>
                                        <label>Label</label>
                                        <input type="text" name="columns[{{ $index }}][label]" value="{{ old("columns.$index.label", $column['label']) }}">
                                    </div>
                                    <div>
                                        <label>Order</label>
                                        <input type="number" min="1" max="99" name="columns[{{ $index }}][order]" value="{{ old("columns.$index.order", $column['order']) }}">
                                    </div>
                                    <label class="check"><input type="checkbox" name="columns[{{ $index }}][accent]" value="1" @checked((bool) ($column['accent'] ?? false))> Accent</label>
                                </div>
                                @if ($details)
                                    <p style="margin:10px 0 0;font-size:.84rem;color:#64748b;">{{ $details['description'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="panel">
                    <h2>Hijri-Miladi Date Style</h2>
                    <p>Use a compact Ramadan-style date column with Hijri day, weekday name, and Gregorian day. Friday can have its own highlight colors.</p>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px;">
                        <button type="submit" name="preview_preset" value="ramadan_classic">Apply Ramadan Style</button>
                    </div>
                    <div class="grid">
                        <div>
                            <label>Date Column Layout</label>
                            <input type="hidden" name="display_options[day_label_use_dual_month_label]" value="0">
                            <select name="display_options[day_label_layout]">
                                <option value="standard" @selected(old('display_options.day_label_layout', $displayOptions['day_label_layout']) === 'standard')>Standard text</option>
                                <option value="hijri_miladi_compact" @selected(old('display_options.day_label_layout', $displayOptions['day_label_layout']) === 'hijri_miladi_compact')>Hijri-Miladi compact</option>
                            </select>
                        </div>
                        <div>
                            <label>Header Suffix</label>
                            <input type="text" name="display_options[day_label_header_suffix]" value="{{ old('display_options.day_label_header_suffix', $displayOptions['day_label_header_suffix']) }}">
                        </div>
                        <div>
                            <label>Weekday Language</label>
                            <select name="display_options[day_label_weekday_language]">
                                <option value="arabic" @selected(old('display_options.day_label_weekday_language', $displayOptions['day_label_weekday_language']) === 'arabic')>Arabic weekday</option>
                                <option value="finnish" @selected(old('display_options.day_label_weekday_language', $displayOptions['day_label_weekday_language']) === 'finnish')>Finnish weekday</option>
                            </select>
                        </div>
                        <div>
                            <label>Primary Hijri Month Label</label>
                            <input type="text" name="display_options[day_label_month_primary]" value="{{ old('display_options.day_label_month_primary', $displayOptions['day_label_month_primary']) }}" placeholder="Ramadan">
                        </div>
                        <div>
                            <label>Secondary Hijri Month Label</label>
                            <input type="text" name="display_options[day_label_month_secondary]" value="{{ old('display_options.day_label_month_secondary', $displayOptions['day_label_month_secondary']) }}" placeholder="Shawwal">
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <label class="check">
                            <input type="checkbox" name="display_options[day_label_use_dual_month_label]" value="1" @checked(old('display_options.day_label_use_dual_month_label', $displayOptions['day_label_use_dual_month_label']))>
                            Show both month labels in the header when one English month includes two Hijri months
                        </label>
                    </div>
                    <div class="grid" style="margin-top:12px;">
                        <div>
                            <label>Hijri Day Color</label>
                            <input type="color" name="display_options[day_label_hijri_day_color]" value="{{ old('display_options.day_label_hijri_day_color', $displayOptions['day_label_hijri_day_color']) }}">
                        </div>
                        <div>
                            <label>Weekday Color</label>
                            <input type="color" name="display_options[day_label_weekday_color]" value="{{ old('display_options.day_label_weekday_color', $displayOptions['day_label_weekday_color']) }}">
                        </div>
                        <div>
                            <label>Friday Weekday Color</label>
                            <input type="color" name="display_options[day_label_friday_color]" value="{{ old('display_options.day_label_friday_color', $displayOptions['day_label_friday_color']) }}">
                        </div>
                        <div>
                            <label>Gregorian Day Color</label>
                            <input type="color" name="display_options[day_label_gregorian_day_color]" value="{{ old('display_options.day_label_gregorian_day_color', $displayOptions['day_label_gregorian_day_color']) }}">
                        </div>
                        <div>
                            <label>Friday Gregorian Day Color</label>
                            <input type="color" name="display_options[day_label_friday_gregorian_day_color]" value="{{ old('display_options.day_label_friday_gregorian_day_color', $displayOptions['day_label_friday_gregorian_day_color']) }}">
                        </div>
                    </div>
                </section>

                <section class="panel submit-panel">
                    <h2>Save Changes</h2>
                    <p>Apply updates to the preview or save this poster template and publication status.</p>
                    <div class="submit-actions">
                        <button name="preview_action" value="apply">Apply To Preview</button>
                        <button class="primary" name="preview_action" value="save">Save Canvas</button>
                    </div>
                </section>
            </aside>

            <main class="canvas-side">
                <section class="canvas-card">
                    <div class="poster-frame">
                        <div id="poster-svg">@include('admin.prayer-posters.svg')</div>
                    </div>
                </section>

                <section class="canvas-card table-editor">
                    <div style="padding:24px 24px 12px;">
                        <h2 style="margin:0 0 6px;font-size:1.15rem;">Poster Table Data</h2>
                        <p style="margin:0;color:#64748b;">Edit the actual row values shown inside the poster without opening a second admin screen. In Hijri-Miladi mode, the last column starts from database Hijri data, and you can optionally add a short marker plus separate Hijri day, weekday, and Gregorian day overrides per row.</p>
                    </div>
                    <div class="table-wrap">
                        <table class="editor-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    @foreach ($columns as $column)
                                        <th>{{ $column['label'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $index => $row)
                                    @if ($row['id'] ?? null)
                                        <tr>
                                            <td>
                                                {{ $row['date']?->format('Y-m-d') }}
                                                <input type="hidden" name="rows[{{ $index }}][id]" value="{{ $row['id'] }}">
                                            </td>
                                            @foreach ($columns as $column)
                                                @php($field = $column['key'])
                                                <td>
                                                    @if ($field === 'day_label' && $displayOptions['day_label_layout'] === 'hijri_miladi_compact')
                                                        @php($compactParts = $row['presentation']['day_label_compact_parts'] ?? ['prefix' => '', 'hijri_day' => '', 'weekday' => '', 'gregorian_day' => ''])
                                                        <div class="compact-day-editor">
                                                            <input
                                                                type="text"
                                                                name="rows[{{ $index }}][day_label_compact][prefix]"
                                                                value="{{ old("rows.$index.day_label_compact.prefix", $compactParts['prefix'] ?? '') }}"
                                                            >
                                                            <input
                                                                type="text"
                                                                name="rows[{{ $index }}][day_label_compact][hijri_day]"
                                                                value="{{ old("rows.$index.day_label_compact.hijri_day", $compactParts['hijri_day'] ?? '') }}"
                                                                placeholder="12"
                                                                inputmode="numeric"
                                                            >
                                                            <input
                                                                type="text"
                                                                dir="{{ old('display_options.day_label_weekday_language', $displayOptions['day_label_weekday_language']) === 'finnish' ? 'ltr' : 'rtl' }}"
                                                                name="rows[{{ $index }}][day_label_compact][weekday]"
                                                                value="{{ old("rows.$index.day_label_compact.weekday", $compactParts['weekday'] ?? '') }}"
                                                                placeholder="{{ old('display_options.day_label_weekday_language', $displayOptions['day_label_weekday_language']) === 'finnish' ? 'Maanantai' : 'الاثنين' }}"
                                                            >
                                                            <input
                                                                type="text"
                                                                name="rows[{{ $index }}][day_label_compact][gregorian_day]"
                                                                value="{{ old("rows.$index.day_label_compact.gregorian_day", $compactParts['gregorian_day'] ?? '') }}"
                                                                placeholder="01"
                                                                inputmode="numeric"
                                                            >
                                                        </div>
                                                    @elseif ($field === 'notes')
                                                        <textarea name="rows[{{ $index }}][values][{{ $field }}]">{{ old("rows.$index.values.$field", $row['values'][$field] ?? '') }}</textarea>
                                                    @elseif (in_array($field, ['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha', 'jumuah'], true))
                                                        <input type="time" name="rows[{{ $index }}][values][{{ $field }}]" value="{{ old("rows.$index.values.$field", $row['values'][$field] ?? '') }}">
                                                    @else
                                                        <input type="text" name="rows[{{ $index }}][values][{{ $field }}]" value="{{ old("rows.$index.values.$field", $row['values'][$field] ?? '') }}">
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </form>
    <script>
        const canvasForm = document.getElementById('poster-canvas-form');
        const posterSvg = document.querySelector('[data-poster-svg]');
        const downloadPngButton = document.getElementById('download-png-button');

        if (canvasForm && posterSvg) {
            const getField = (name) => canvasForm.elements.namedItem(name);

            const updatePosterText = (field) => {
                const input = getField(field);
                const target = posterSvg.querySelector(`[data-poster-text="${field}"]`);

                if (input && target) {
                    target.textContent = input.value || '';
                }
            };

            const updatePosterColor = (field, selector) => {
                const input = getField(field);
                const target = posterSvg.querySelector(selector);

                if (input && target) {
                    target.setAttribute('fill', input.value);
                }
            };

            const applyDayLabelMode = () => {
                const mode = getField('display_options[day_label_layout]')?.value || 'standard';
                const header = posterSvg.querySelector('[data-column-header="day_label"]');

                if (header) {
                    const labelInput = [...canvasForm.querySelectorAll('input[name^="columns["][name$="[label]"]')]
                        .find((input) => {
                            const keyInput = input.closest('.column-card')?.querySelector('input[name$="[key]"]');

                            return keyInput?.value === 'day_label';
                        });

                    header.textContent = mode === 'hijri_miladi_compact'
                        ? 'Hijri-Miladi'
                        : (labelInput?.value || header.dataset.columnDefaultLabel || header.textContent);
                }

                posterSvg.querySelectorAll('[data-day-label-mode="compact"]').forEach((node) => {
                    node.style.display = mode === 'hijri_miladi_compact' ? '' : 'none';
                });

                posterSvg.querySelectorAll('[data-day-label-mode="standard"]').forEach((node) => {
                    node.style.display = mode === 'hijri_miladi_compact' ? 'none' : '';
                });
            };

            const applyDayLabelColors = () => {
                const hijriColor = getField('display_options[day_label_hijri_day_color]')?.value;
                const weekdayColor = getField('display_options[day_label_weekday_color]')?.value;
                const fridayColor = getField('display_options[day_label_friday_color]')?.value;
                const gregorianColor = getField('display_options[day_label_gregorian_day_color]')?.value;
                const fridayGregorianColor = getField('display_options[day_label_friday_gregorian_day_color]')?.value;

                posterSvg.querySelectorAll('[data-day-label-part="hijri-day"]').forEach((node) => {
                    if (hijriColor) {
                        node.setAttribute('fill', hijriColor);
                    }
                });

                posterSvg.querySelectorAll('[data-day-label-part="weekday"]').forEach((node) => {
                    node.setAttribute('fill', node.dataset.isFriday === '1' ? fridayColor : weekdayColor);
                });

                posterSvg.querySelectorAll('[data-day-label-part="prefix"]').forEach((node) => {
                    node.setAttribute('fill', node.dataset.isFriday === '1' ? fridayColor : weekdayColor);
                });

                posterSvg.querySelectorAll('[data-day-label-part="gregorian-day"]').forEach((node) => {
                    node.setAttribute('fill', node.dataset.isFriday === '1' ? fridayGregorianColor : gregorianColor);
                });

                posterSvg.querySelectorAll('[data-day-label-part="separator"]').forEach((node) => {
                    node.setAttribute('fill', node.dataset.isFriday === '1' ? fridayGregorianColor : gregorianColor);
                });

                posterSvg.querySelectorAll('[data-day-label-part="custom-override"]').forEach((node) => {
                    node.setAttribute('fill', node.dataset.isFriday === '1' ? fridayColor : weekdayColor);
                });
            };

            const applyLivePreview = () => {
                ['title', 'subtitle', 'location_text', 'date_text', 'footer_text'].forEach(updatePosterText);
                updatePosterColor('text_colors[title]', '[data-poster-text="title"]');
                updatePosterColor('text_colors[subtitle]', '[data-poster-text="subtitle"]');
                updatePosterColor('text_colors[location_text]', '[data-poster-text="location_text"]');
                updatePosterColor('text_colors[date_text]', '[data-poster-text="date_text"]');
                updatePosterColor('text_colors[footer_text]', '[data-poster-text="footer_text"]');
                applyDayLabelMode();
                applyDayLabelColors();
            };

            applyLivePreview();
        }

        if (posterSvg && downloadPngButton) {
            downloadPngButton.addEventListener('click', async () => {
                const serializer = new XMLSerializer();
                const svgMarkup = serializer.serializeToString(posterSvg);
                const svgBlob = new Blob([svgMarkup], { type: 'image/svg+xml;charset=utf-8' });
                const svgUrl = URL.createObjectURL(svgBlob);
                const image = new Image();

                image.onload = () => {
                    const viewBox = posterSvg.viewBox.baseVal;
                    const width = Math.round(viewBox?.width || posterSvg.clientWidth || 1240);
                    const height = Math.round(viewBox?.height || posterSvg.clientHeight || 1754);
                    const canvas = document.createElement('canvas');
                    const context = canvas.getContext('2d');

                    canvas.width = width;
                    canvas.height = height;

                    if (! context) {
                        URL.revokeObjectURL(svgUrl);
                        return;
                    }

                    context.fillStyle = '#ffffff';
                    context.fillRect(0, 0, width, height);
                    context.drawImage(image, 0, 0, width, height);

                    URL.revokeObjectURL(svgUrl);

                    canvas.toBlob((blob) => {
                        if (! blob) {
                            return;
                        }

                        const pngUrl = URL.createObjectURL(blob);
                        const link = document.createElement('a');
                        link.href = pngUrl;
                        link.download = `${downloadPngButton.dataset.downloadName || 'prayer-poster'}.png`;
                        document.body.appendChild(link);
                        link.click();
                        link.remove();
                        URL.revokeObjectURL(pngUrl);
                    }, 'image/png');
                };

                image.onerror = () => {
                    URL.revokeObjectURL(svgUrl);
                };

                image.src = svgUrl;
            });
        }
    </script>
</body>
</html>
