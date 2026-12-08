<?php

namespace App\Support;

use App\Models\PrayerPosterTemplate;
use App\Models\PrayerTiming;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PrayerPosterBuilder
{
    public static function availableColumns(): array
    {
        return [
            'day_label' => ['label' => 'Day / Date', 'width' => 220, 'description' => 'Custom day text such as Arabic weekday plus Gregorian date.'],
            'hijri_label' => ['label' => 'Hijri Date', 'width' => 170, 'description' => 'Optional custom Hijri label for any month of the year.'],
            'fajr' => ['label' => 'Fajr', 'width' => 135, 'description' => 'Prayer time'],
            'sunrise' => ['label' => 'Sunrise', 'width' => 150, 'description' => 'Sunrise time'],
            'dhuhr' => ['label' => 'Dhuhr', 'width' => 145, 'description' => 'Prayer time'],
            'asr' => ['label' => 'Asr', 'width' => 135, 'description' => 'Prayer time'],
            'maghrib' => ['label' => 'Maghrib', 'width' => 160, 'description' => 'Prayer time'],
            'isha' => ['label' => 'Isha', 'width' => 135, 'description' => 'Prayer time'],
            'jumuah' => ['label' => 'Jumuah', 'width' => 150, 'description' => 'Friday prayer or special congregation time.'],
            'special_label' => ['label' => 'Special Column', 'width' => 170, 'description' => 'Eid markers, event notes, or any special daily text.'],
            'notes' => ['label' => 'Notes', 'width' => 250, 'description' => 'Longer notes for each day.'],
        ];
    }

    public static function defaultColumns(): array
    {
        return [
            ['key' => 'isha', 'label' => 'Isha', 'enabled' => true, 'order' => 1, 'accent' => false],
            ['key' => 'maghrib', 'label' => 'Maghrib', 'enabled' => true, 'order' => 2, 'accent' => true],
            ['key' => 'asr', 'label' => 'Asr', 'enabled' => true, 'order' => 3, 'accent' => false],
            ['key' => 'dhuhr', 'label' => 'Dhuhr', 'enabled' => true, 'order' => 4, 'accent' => false],
            ['key' => 'sunrise', 'label' => 'Sunrise', 'enabled' => true, 'order' => 5, 'accent' => false],
            ['key' => 'fajr', 'label' => 'Fajr', 'enabled' => true, 'order' => 6, 'accent' => true],
            ['key' => 'day_label', 'label' => 'Miladi Date', 'enabled' => true, 'order' => 7, 'accent' => false],
            ['key' => 'hijri_label', 'label' => 'Hijri Date', 'enabled' => false, 'order' => 8, 'accent' => true],
            ['key' => 'special_label', 'label' => 'Special', 'enabled' => false, 'order' => 9, 'accent' => true],
            ['key' => 'jumuah', 'label' => 'Jumuah', 'enabled' => false, 'order' => 10, 'accent' => false],
            ['key' => 'notes', 'label' => 'Notes', 'enabled' => false, 'order' => 11, 'accent' => false],
        ];
    }

    public static function normalizedColumns(?array $columns): array
    {
        $available = self::availableColumns();
        $defaults = collect(self::defaultColumns())->keyBy('key');

        return collect($columns ?: self::defaultColumns())
            ->map(function (array $column) use ($available, $defaults) {
                $key = $column['key'] ?? null;

                if (! $key || ! isset($available[$key])) {
                    return null;
                }

                $default = $defaults->get($key);

                return [
                    'key' => $key,
                    'label' => trim((string) ($column['label'] ?? $default['label'] ?? $available[$key]['label'])) ?: $available[$key]['label'],
                    'enabled' => (bool) ($column['enabled'] ?? false),
                    'order' => max(1, (int) ($column['order'] ?? $default['order'] ?? 99)),
                    'accent' => (bool) ($column['accent'] ?? false),
                    'width' => $available[$key]['width'],
                ];
            })
            ->filter()
            ->sortBy(['order', 'key'])
            ->values()
            ->all();
    }

    /**
     * A new template with the house colours, before anyone has edited it.
     */
    public static function blankTemplate(): PrayerPosterTemplate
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
            'display_options' => self::defaultDisplayOptions(),
            'columns' => self::defaultColumns(),
        ]);
    }

    public static function posterData(PrayerPosterTemplate $template): array
    {
        $textColors = array_merge([
            'title' => $template->body_text_color ?: '#111827',
            'subtitle' => $template->body_text_color ?: '#111827',
            'location_text' => $template->body_text_color ?: '#111827',
            'date_text' => $template->accent_text_color ?: '#d92222',
            'footer_text' => $template->body_text_color ?: '#111827',
        ], $template->text_colors ?? []);

        $displayOptions = array_merge(self::defaultDisplayOptions(), $template->display_options ?? []);

        $columns = collect(self::normalizedColumns($template->columns))
            ->filter(fn (array $column) => $column['enabled'])
            ->values();

        if ($columns->isEmpty()) {
            $columns = collect(self::normalizedColumns(self::defaultColumns()))
                ->filter(fn (array $column) => $column['enabled'])
                ->values();
        }

        // whereDate, not whereBetween: SQLite keeps the date as "Y-m-d 00:00:00",
        // which sorts after the plain end date and would drop the last day.
        $rows = PrayerTiming::query()
            ->whereDate('date', '>=', $template->start_date->toDateString())
            ->whereDate('date', '<=', $template->end_date->toDateString())
            ->orderBy('date')
            ->get();

        $autoMonthLabels = self::resolveAutoMonthLabels($rows);

        $rows = $rows
            ->map(fn (PrayerTiming $timing) => self::mapTimingRow($timing, $columns, $displayOptions))
            ->values();

        if ($rows->isEmpty()) {
            $rows = collect([
                [
                    'date' => null,
                    'values' => $columns->mapWithKeys(fn (array $column) => [$column['key'] => $column['key'] === 'day_label' ? 'No prayer timings in this range' : '']),
                ],
            ]);
        }

        $totalBaseWidth = max(1, $columns->sum('width'));
        $posterWidth = 1240;
        $contentWidth = 1120;
        $columnGap = 6;
        $availableColumnWidth = max(1, $contentWidth - ($columnGap * max(0, $columns->count() - 1)));
        $scale = $availableColumnWidth / $totalBaseWidth;

        $columnLayout = $columns->map(function (array $column) use ($scale) {
            $column['render_width'] = max(72, (int) round($column['width'] * $scale));

            return $column;
        })->map(function (array $column) use ($displayOptions) {
            if ($column['key'] === 'day_label' && $displayOptions['day_label_layout'] === 'hijri_miladi_compact') {
                $column['label'] = 'Hijri-Miladi';
            }

            return $column;
        })->values();

        $widthDifference = $availableColumnWidth - $columnLayout->sum('render_width');

        if ($columnLayout->isNotEmpty() && $widthDifference !== 0) {
            $lastIndex = $columnLayout->count() - 1;
            $columnLayout = $columnLayout->map(function (array $column, int $index) use ($lastIndex, $widthDifference) {
                if ($index === $lastIndex) {
                    $column['render_width'] = max(72, $column['render_width'] + $widthDifference);
                }

                return $column;
            })->values();
        }

        return [
            'template' => $template,
            'columns' => $columnLayout,
            'rows' => $rows,
            'textColors' => $textColors,
            'displayOptions' => $displayOptions,
            'autoMonthLabels' => $autoMonthLabels,
            'dimensions' => [
                'width' => $posterWidth,
                'height' => 266 + 58 + max(1, $rows->count()) * 39 + ($template->footer_text ? 68 : 0),
                'margin' => 60,
                'header_height' => 56,
                'row_height' => 39,
                'top_offset' => 220,
            ],
        ];
    }

    protected static function mapTimingRow(PrayerTiming $timing, Collection $columns, array $displayOptions): array
    {
        $values = [];
        $defaultDayLabel = self::defaultGregorianDayLabel($timing);
        $compactOverrideParts = self::resolveCompactDayLabelOverrideParts($timing);
        $customDayLabelOverride = self::resolveCustomDayLabelOverride($timing);
        $weekdayLanguage = $displayOptions['day_label_weekday_language'] ?? 'arabic';
        $compactParts = $compactOverrideParts
            ? self::normalizeCompactPartsForWeekdayLanguage($timing, $compactOverrideParts, $weekdayLanguage)
            : self::defaultCompactDayLabelParts($timing, $weekdayLanguage);
        $compactDayLabelText = self::compactPartsToText($compactParts);

        foreach ($columns as $column) {
            $key = $column['key'];
            $value = match ($key) {
                'day_label' => $displayOptions['day_label_layout'] === 'hijri_miladi_compact'
                    ? ($customDayLabelOverride ?: $compactDayLabelText)
                    : ($timing->day_label ?: $defaultDayLabel),
                'hijri_label' => $timing->hijri_label,
                'special_label' => $timing->special_label,
                'notes' => $timing->notes,
                'jumuah' => $timing->jumuah,
                default => $timing->{$key},
            };

            $values[$key] = self::formatValue($key, $value);
        }

        return [
            'id' => $timing->id,
            'date' => $timing->date,
            'values' => $values,
            'presentation' => [
                'is_friday' => $timing->date?->isFriday() ?? false,
                'arabic_weekday' => self::arabicWeekdayLabel($timing->date),
                'finnish_weekday' => self::finnishWeekdayLabel($timing->date),
                'gregorian_day' => $timing->date?->format('d') ?? '',
                'hijri_day' => $timing->hijri_day ? str_pad((string) $timing->hijri_day, 2, '0', STR_PAD_LEFT) : '',
                'hijri_month_name' => $timing->hijri_month_name ?: '',
                'day_label_text' => $displayOptions['day_label_layout'] === 'hijri_miladi_compact'
                    ? ($customDayLabelOverride ?: $compactDayLabelText)
                    : ($timing->day_label ?: $defaultDayLabel),
                'day_label_override' => $customDayLabelOverride,
                'day_label_compact_parts' => $compactParts,
                'day_label_has_compact_override' => $compactOverrideParts !== null,
            ],
        ];
    }

    protected static function formatValue(string $key, mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $text = trim((string) $value);

        if ($text === '') {
            return '';
        }

        if (in_array($key, ['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha', 'jumuah'], true)) {
            return substr($text, 0, 5);
        }

        return $text;
    }

    public static function defaultDisplayOptions(): array
    {
        return [
            'day_label_layout' => 'standard',
            'day_label_month_primary' => '',
            'day_label_month_secondary' => '',
            'day_label_use_dual_month_label' => false,
            'day_label_header_suffix' => 'Miladi',
            'day_label_weekday_language' => 'arabic',
            'day_label_hijri_day_color' => '#10b981',
            'day_label_weekday_color' => '#111827',
            'day_label_friday_color' => '#dc2626',
            'day_label_gregorian_day_color' => '#ef4444',
            'day_label_friday_gregorian_day_color' => '#dc2626',
        ];
    }

    protected static function resolveAutoMonthLabels(Collection $rows): array
    {
        $months = $rows
            ->pluck('hijri_month_name')
            ->filter()
            ->unique()
            ->values();

        return [
            'primary' => (string) ($months->get(0) ?? 'Hijri'),
            'secondary' => (string) ($months->get(1) ?? ''),
        ];
    }

    protected static function arabicWeekdayLabel(?Carbon $date): string
    {
        if (! $date) {
            return '';
        }

        return match ($date->dayOfWeekIso) {
            1 => 'الاثنين',
            2 => 'الثلاثاء',
            3 => 'الأربعاء',
            4 => 'الخميس',
            5 => 'الجمعة',
            6 => 'السبت',
            default => 'الأحد',
        };
    }

    protected static function finnishWeekdayLabel(?Carbon $date): string
    {
        if (! $date) {
            return '';
        }

        return match ($date->dayOfWeekIso) {
            1 => 'Maanantai',
            2 => 'Tiistai',
            3 => 'Keskiviikko',
            4 => 'Torstai',
            5 => 'Perjantai',
            6 => 'Lauantai',
            default => 'Sunnuntai',
        };
    }

    public static function defaultGregorianDayLabel(PrayerTiming $timing): string
    {
        return $timing->date?->format('D - d M') ?? '';
    }

    protected static function resolveCustomDayLabelOverride(PrayerTiming $timing): ?string
    {
        $dayLabel = trim((string) ($timing->day_label ?? ''));

        if ($dayLabel === '') {
            return null;
        }

        return $dayLabel !== self::defaultGregorianDayLabel($timing) ? $dayLabel : null;
    }

    public static function buildCompactDayLabelText(PrayerTiming $timing, string $weekdayLanguage = 'arabic'): string
    {
        return self::compactPartsToText(self::defaultCompactDayLabelParts($timing, $weekdayLanguage));
    }

    public static function defaultCompactDayLabelParts(PrayerTiming $timing, string $weekdayLanguage = 'arabic'): array
    {
        $hijriDay = $timing->hijri_day ? str_pad((string) $timing->hijri_day, 2, '0', STR_PAD_LEFT) : '';
        $weekday = $weekdayLanguage === 'finnish'
            ? self::finnishWeekdayLabel($timing->date)
            : self::arabicWeekdayLabel($timing->date);
        $gregorianDay = $timing->date?->format('d') ?? '';

        return [
            'prefix' => '',
            'hijri_day' => $hijriDay,
            'weekday' => $weekday,
            'gregorian_day' => $gregorianDay,
        ];
    }

    public static function compactPartsToText(array $parts): string
    {
        $prefix = trim((string) ($parts['prefix'] ?? ''));
        $hijriDay = trim((string) ($parts['hijri_day'] ?? ''));
        $weekday = trim((string) ($parts['weekday'] ?? ''));
        $gregorianDay = trim((string) ($parts['gregorian_day'] ?? ''));

        return trim(collect([$prefix, $hijriDay, $weekday, $gregorianDay !== '' ? '- '.$gregorianDay : ''])
            ->filter(fn (string $part) => trim($part) !== '')
            ->implode(' '));
    }

    public static function resolveCompactDayLabelOverrideParts(PrayerTiming $timing): ?array
    {
        $dayLabel = trim((string) ($timing->day_label ?? ''));

        if (! str_starts_with($dayLabel, 'compact::')) {
            return null;
        }

        $parts = explode('||', substr($dayLabel, 9), 4);

        return [
            'prefix' => trim((string) ($parts[0] ?? '')),
            'hijri_day' => trim((string) ($parts[1] ?? '')),
            'weekday' => trim((string) ($parts[2] ?? '')),
            'gregorian_day' => trim((string) ($parts[3] ?? '')),
        ];
    }

    public static function normalizeCompactPartsForWeekdayLanguage(
        PrayerTiming $timing,
        array $parts,
        string $weekdayLanguage = 'arabic'
    ): array {
        $normalized = [
            'prefix' => trim((string) ($parts['prefix'] ?? '')),
            'hijri_day' => trim((string) ($parts['hijri_day'] ?? '')),
            'weekday' => trim((string) ($parts['weekday'] ?? '')),
            'gregorian_day' => trim((string) ($parts['gregorian_day'] ?? '')),
        ];

        $arabicWeekday = self::arabicWeekdayLabel($timing->date);
        $finnishWeekday = self::finnishWeekdayLabel($timing->date);

        if (in_array($normalized['weekday'], [$arabicWeekday, $finnishWeekday], true)) {
            $normalized['weekday'] = $weekdayLanguage === 'finnish' ? $finnishWeekday : $arabicWeekday;
        }

        return $normalized;
    }

    public static function compactPartsMatchDateDefaults(PrayerTiming $timing, array $parts): bool
    {
        $normalized = [
            'prefix' => trim((string) ($parts['prefix'] ?? '')),
            'hijri_day' => trim((string) ($parts['hijri_day'] ?? '')),
            'weekday' => trim((string) ($parts['weekday'] ?? '')),
            'gregorian_day' => trim((string) ($parts['gregorian_day'] ?? '')),
        ];

        $defaultArabic = self::defaultCompactDayLabelParts($timing, 'arabic');
        $defaultFinnish = self::defaultCompactDayLabelParts($timing, 'finnish');

        return $normalized['prefix'] === '' &&
            $normalized['hijri_day'] === ($defaultArabic['hijri_day'] ?? '') &&
            $normalized['gregorian_day'] === ($defaultArabic['gregorian_day'] ?? '') &&
            in_array($normalized['weekday'], [$defaultArabic['weekday'] ?? '', $defaultFinnish['weekday'] ?? ''], true);
    }
}
