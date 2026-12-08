<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrayerPosterTemplate;
use App\Models\PrayerTiming;
use App\Support\PrayerPosterBuilder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrayerPosterTemplateController extends Controller
{
    public function index()
    {
        $templates = PrayerPosterTemplate::query()->latest()->get();

        return view('admin.prayer-posters.index', compact('templates'));
    }

    public function create(Request $request)
    {
        $source = $this->copySource($request->query('copy_from'));

        return view('admin.prayer-posters.form', [
            'template' => $source ? $source->copyForNextPeriod() : $this->blankTemplate(),
            'availableColumns' => PrayerPosterBuilder::availableColumns(),
            // Every other template, newest first, so next month can start from
            // last month rather than from an empty form with thirty fields.
            'copyableTemplates' => PrayerPosterTemplate::query()
                ->orderByDesc('start_date')
                ->get(['id', 'name', 'start_date', 'end_date']),
            'copySource' => $source,
        ]);
    }

    /**
     * Create next month's poster from this one in a single press and open it,
     * for the common case where nothing but the dates needs to change.
     */
    public function duplicate(PrayerPosterTemplate $prayer_poster)
    {
        $copy = $prayer_poster->copyForNextPeriod();
        $copy->save();

        return redirect()
            ->route('admin.prayer-posters.preview', $copy)
            ->with('status', 'Copied "'.$prayer_poster->name.'". The wording, columns and colours came across — check the dates.');
    }

    protected function copySource(mixed $id): ?PrayerPosterTemplate
    {
        return filled($id)
            ? PrayerPosterTemplate::query()->find($id)
            : null;
    }

    protected function blankTemplate(): PrayerPosterTemplate
    {
        return new PrayerPosterTemplate([
            'start_date' => now()->startOfMonth(),
            'end_date' => now()->endOfMonth(),
            'header_background_color' => '#234034',
            'header_text_color' => '#f8fafc',
            'body_text_color' => '#1f2937',
            'accent_text_color' => '#b45309',
            'border_color' => '#cbd5d1',
            'is_published' => false,
            'text_colors' => [
                'title' => '#1f2937',
                'subtitle' => '#475569',
                'location_text' => '#334155',
                'date_text' => '#b45309',
                'footer_text' => '#334155',
            ],
            'display_options' => PrayerPosterBuilder::defaultDisplayOptions(),
            'columns' => PrayerPosterBuilder::defaultColumns(),
        ]);
    }

    public function store(Request $request)
    {
        // The create form draws the five headline colours and the columns, but
        // not the per-text colours or the day-label options — so a copy carries
        // its source through the POST and those come from the source rather
        // than silently resetting to defaults on save.
        $template = PrayerPosterTemplate::query()->create(
            $this->validatedData($request, $this->copySource($request->input('copy_from')))
        );

        return redirect()->route('admin.prayer-posters.preview', $template)->with('status', 'Prayer poster template created.');
    }

    public function edit(PrayerPosterTemplate $prayer_poster)
    {
        return redirect()->route('admin.prayer-posters.preview', $prayer_poster);
    }

    public function update(Request $request, PrayerPosterTemplate $prayer_poster)
    {
        $prayer_poster->update($this->validatedData($request));

        return back()->with('status', 'Prayer poster template updated.');
    }

    public function inlinePublish(Request $request, PrayerPosterTemplate $prayer_poster)
    {
        $prayer_poster->update([
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('status', $prayer_poster->is_published ? 'Poster published.' : 'Poster unpublished.');
    }

    public function destroy(PrayerPosterTemplate $prayer_poster)
    {
        $prayer_poster->delete();

        return redirect()->route('admin.prayer-posters.index')->with('status', 'Prayer poster template deleted.');
    }

    public function preview(PrayerPosterTemplate $prayer_poster)
    {
        return view('admin.prayer-posters.preview', array_merge(
            $this->previewPayload($prayer_poster),
            [
                'availableColumns' => PrayerPosterBuilder::availableColumns(),
                'editableColumns' => PrayerPosterBuilder::normalizedColumns($prayer_poster->columns),
            ],
        ));
    }

    public function updatePreview(Request $request, PrayerPosterTemplate $prayer_poster)
    {
        $previewAction = $request->input('preview_action', 'save');
        $previewPreset = $request->input('preview_preset');

        if ($previewPreset === 'ramadan_classic') {
            $displayOptions = array_merge(
                PrayerPosterBuilder::defaultDisplayOptions(),
                $request->input('display_options', [])
            );

            $displayOptions['day_label_layout'] = 'hijri_miladi_compact';
            $displayOptions['day_label_header_suffix'] = trim((string) ($displayOptions['day_label_header_suffix'] ?? '')) ?: 'Miladi';
            $displayOptions['day_label_use_dual_month_label'] = true;

            $columns = collect($request->input('columns', []))
                ->map(function (array $column) {
                    if (($column['key'] ?? null) === 'day_label') {
                        $column['enabled'] = '1';
                        $column['label'] = 'Hijri-Miladi';
                    }

                    return $column;
                })
                ->all();

            $request->merge([
                'display_options' => $displayOptions,
                'columns' => $columns,
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'location_text' => ['nullable', 'string', 'max:255'],
            'date_text' => ['nullable', 'string', 'max:255'],
            'footer_text' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_published' => ['nullable', 'boolean'],
            'header_background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'body_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'border_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors' => ['required', 'array'],
            'text_colors.title' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors.subtitle' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors.location_text' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors.date_text' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors.footer_text' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'display_options' => ['required', 'array'],
            'display_options.day_label_layout' => ['required', 'in:standard,hijri_miladi_compact'],
            'display_options.day_label_month_primary' => ['nullable', 'string', 'max:255'],
            'display_options.day_label_month_secondary' => ['nullable', 'string', 'max:255'],
            'display_options.day_label_use_dual_month_label' => ['nullable', 'boolean'],
            'display_options.day_label_header_suffix' => ['nullable', 'string', 'max:255'],
            'display_options.day_label_weekday_language' => ['required', 'in:arabic,finnish'],
            'display_options.day_label_hijri_day_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'display_options.day_label_weekday_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'display_options.day_label_friday_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'display_options.day_label_gregorian_day_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'display_options.day_label_friday_gregorian_day_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'columns' => ['required', 'array'],
            'columns.*.key' => ['required', 'string', Rule::in(array_keys(PrayerPosterBuilder::availableColumns()))],
            'columns.*.label' => ['nullable', 'string', 'max:255'],
            'columns.*.order' => ['nullable', 'integer', 'min:1', 'max:99'],
            'column_labels' => ['nullable', 'array'],
            'column_labels.*' => ['nullable', 'string', 'max:255'],
            'rows' => ['nullable', 'array'],
            'rows.*.id' => ['required', 'integer', 'exists:prayer_timings,id'],
            'rows.*.values' => ['nullable', 'array'],
            'rows.*.day_label_compact' => ['nullable', 'array'],
            'rows.*.day_label_compact.prefix' => ['nullable', 'string', 'max:50'],
            'rows.*.day_label_compact.hijri_day' => ['nullable', 'string', 'max:50'],
            'rows.*.day_label_compact.weekday' => ['nullable', 'string', 'max:255'],
            'rows.*.day_label_compact.gregorian_day' => ['nullable', 'string', 'max:50'],
        ]);

        $updatedColumns = PrayerPosterBuilder::normalizedColumns(
            collect($validated['columns'])->map(function (array $column, int $index) use ($request) {
                $key = $column['key'];

                return [
                    'key' => $key,
                    'label' => $column['label'] ?? null,
                    'order' => $column['order'] ?? $index + 1,
                    'enabled' => $request->boolean("columns.$index.enabled"),
                    'accent' => $request->boolean("columns.$index.accent"),
                ];
            })->all()
        );

        $prayer_poster->update([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'location_text' => $validated['location_text'] ?? null,
            'date_text' => $validated['date_text'] ?? null,
            'footer_text' => $validated['footer_text'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'header_background_color' => $validated['header_background_color'],
            'header_text_color' => $validated['header_text_color'],
            'body_text_color' => $validated['body_text_color'],
            'accent_text_color' => $validated['accent_text_color'],
            'border_color' => $validated['border_color'],
            'is_published' => $request->boolean('is_published'),
            'text_colors' => $validated['text_colors'],
            'display_options' => array_merge(
                PrayerPosterBuilder::defaultDisplayOptions(),
                $validated['display_options'],
                ['day_label_use_dual_month_label' => $request->boolean('display_options.day_label_use_dual_month_label')]
            ),
            'columns' => $updatedColumns,
        ]);

        $timings = PrayerTiming::query()
            ->whereIn('id', collect($validated['rows'] ?? [])->pluck('id'))
            ->get()
            ->keyBy('id');

        foreach ($validated['rows'] ?? [] as $row) {
            $timing = $timings->get((int) $row['id']);

            if (! $timing) {
                continue;
            }

            $timing->update($this->sanitizePreviewTimingValues(
                $row['values'] ?? [],
                $timing,
                $row['day_label_compact'] ?? null
            ));
        }

        return redirect()
            ->route('admin.prayer-posters.preview', $prayer_poster)
            ->with('status', $previewPreset === 'ramadan_classic'
                ? 'Ramadan style applied to preview.'
                : ($previewAction === 'apply' ? 'Preview updated.' : 'Canvas changes saved.'));
    }

    public function svg(PrayerPosterTemplate $prayer_poster)
    {
        return response()
            ->view('admin.prayer-posters.svg', $this->previewPayload($prayer_poster))
            ->header('Content-Type', 'image/svg+xml');
    }

    public function downloadSvg(PrayerPosterTemplate $prayer_poster)
    {
        return response()
            ->view('admin.prayer-posters.svg', $this->previewPayload($prayer_poster))
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="'.$this->downloadName($prayer_poster).'.svg"');
    }

    protected function previewPayload(PrayerPosterTemplate $template): array
    {
        return PrayerPosterBuilder::posterData($template);
    }

    protected function sanitizePreviewTimingValues(array $values, PrayerTiming $timing, ?array $compactDayLabel = null): array
    {
        $weekdayLanguage = request()->input(
            'display_options.day_label_weekday_language',
            PrayerPosterBuilder::defaultDisplayOptions()['day_label_weekday_language']
        );

        $allowed = [
            'day_label',
            'hijri_label',
            'fajr',
            'sunrise',
            'dhuhr',
            'asr',
            'maghrib',
            'isha',
            'jumuah',
            'special_label',
            'notes',
        ];

        $sanitized = [];

        if ($compactDayLabel !== null) {
            $normalizedCompact = [
                'prefix' => trim((string) ($compactDayLabel['prefix'] ?? '')),
                'hijri_day' => trim((string) ($compactDayLabel['hijri_day'] ?? '')),
                'weekday' => trim((string) ($compactDayLabel['weekday'] ?? '')),
                'gregorian_day' => trim((string) ($compactDayLabel['gregorian_day'] ?? '')),
            ];

            $normalizedCompact = PrayerPosterBuilder::normalizeCompactPartsForWeekdayLanguage(
                $timing,
                $normalizedCompact,
                $weekdayLanguage
            );

            $defaultCompactParts = PrayerPosterBuilder::defaultCompactDayLabelParts($timing, $weekdayLanguage);

            if (
                $normalizedCompact['prefix'] === ($defaultCompactParts['prefix'] ?? '') &&
                $normalizedCompact['hijri_day'] === ($defaultCompactParts['hijri_day'] ?? '') &&
                $normalizedCompact['weekday'] === ($defaultCompactParts['weekday'] ?? '') &&
                $normalizedCompact['gregorian_day'] === ($defaultCompactParts['gregorian_day'] ?? '')
            ) {
                $sanitized['day_label'] = null;
            } elseif (PrayerPosterBuilder::compactPartsMatchDateDefaults($timing, $normalizedCompact)) {
                $sanitized['day_label'] = null;
            } elseif (
                $normalizedCompact['prefix'] === '' &&
                $normalizedCompact['hijri_day'] === '' &&
                $normalizedCompact['weekday'] === '' &&
                $normalizedCompact['gregorian_day'] === ''
            ) {
                $sanitized['day_label'] = null;
            } else {
                $sanitized['day_label'] = 'compact::'.$normalizedCompact['prefix'].'||'.$normalizedCompact['hijri_day'].'||'.$normalizedCompact['weekday'].'||'.$normalizedCompact['gregorian_day'];
            }
        }

        foreach ($allowed as $field) {
            if (! array_key_exists($field, $values)) {
                continue;
            }

            $value = is_string($values[$field] ?? null) ? trim($values[$field]) : $values[$field];

            if ($field === 'day_label') {
                if ($compactDayLabel !== null) {
                    continue;
                }

                $defaultGregorianLabel = PrayerPosterBuilder::defaultGregorianDayLabel($timing);
                $defaultCompactLabel = PrayerPosterBuilder::buildCompactDayLabelText($timing, $weekdayLanguage);

                if ($value === '' || $value === $defaultGregorianLabel || $value === $defaultCompactLabel) {
                    $sanitized[$field] = null;
                } else {
                    $sanitized[$field] = $value;
                }

                continue;
            }

            if (in_array($field, ['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha', 'jumuah'], true)) {
                $sanitized[$field] = $value ?: null;

                continue;
            }

            $sanitized[$field] = $value ?: null;
        }

        return $sanitized;
    }

    protected function validatedData(Request $request, ?PrayerPosterTemplate $inheritFrom = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'location_text' => ['nullable', 'string', 'max:255'],
            'date_text' => ['nullable', 'string', 'max:255'],
            'footer_text' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_published' => ['nullable', 'boolean'],
            'header_background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'body_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'border_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors' => ['nullable', 'array'],
            'text_colors.title' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors.subtitle' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors.location_text' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors.date_text' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_colors.footer_text' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'display_options' => ['nullable', 'array'],
            'display_options.day_label_weekday_language' => ['nullable', 'in:arabic,finnish'],
            'columns' => ['required', 'array'],
            'columns.*.label' => ['nullable', 'string', 'max:255'],
            'columns.*.order' => ['nullable', 'integer', 'min:1', 'max:99'],
            'columns.*.key' => ['required', 'string', Rule::in(array_keys(PrayerPosterBuilder::availableColumns()))],
        ]);

        $validated['columns'] = PrayerPosterBuilder::normalizedColumns(
            collect($validated['columns'])->map(function (array $column, string $key) use ($request) {
                return [
                    'key' => $column['key'] ?? $key,
                    'label' => $column['label'] ?? null,
                    'order' => $column['order'] ?? null,
                    'enabled' => $request->boolean("columns.$key.enabled"),
                    'accent' => $request->boolean("columns.$key.accent"),
                ];
            })->values()->all()
        );

        // Three layers, weakest first: the defaults, then anything inherited
        // from the poster this one was copied from, then whatever the form
        // actually posted.
        $validated['text_colors'] = array_merge(
            [
                'title' => $validated['body_text_color'],
                'subtitle' => $validated['body_text_color'],
                'location_text' => $validated['body_text_color'],
                'date_text' => $validated['accent_text_color'],
                'footer_text' => $validated['body_text_color'],
            ],
            $inheritFrom?->text_colors ?? [],
            $validated['text_colors'] ?? []
        );

        $validated['display_options'] = array_merge(
            PrayerPosterBuilder::defaultDisplayOptions(),
            $inheritFrom?->display_options ?? [],
            $validated['display_options'] ?? []
        );

        // A month name printed over another month's rows is the copy being
        // wrong where nobody proofreads, so it never comes across.
        if ($inheritFrom) {
            $validated['display_options']['day_label_month_primary'] = '';
            $validated['display_options']['day_label_month_secondary'] = '';
        }

        $validated['is_published'] = $request->boolean('is_published');

        return $validated;
    }

    protected function downloadName(PrayerPosterTemplate $template): string
    {
        return str($template->name)->slug()->value() ?: 'prayer-poster';
    }
}
