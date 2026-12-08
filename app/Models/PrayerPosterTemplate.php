<?php

namespace App\Models;

use App\Support\HijriMonths;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Throwable;

class PrayerPosterTemplate extends Model
{
    protected $fillable = [
        'name',
        'title',
        'subtitle',
        'location_text',
        'date_text',
        'footer_text',
        'start_date',
        'end_date',
        'columns',
        'header_background_color',
        'header_text_color',
        'body_text_color',
        'accent_text_color',
        'border_color',
        'text_colors',
        'display_options',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'columns' => 'array',
            'text_colors' => 'array',
            'display_options' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Everything a new month inherits from the month before it: the wording,
     * the columns and the colours.
     *
     * Deliberately not here — the two things that are about *this* month and
     * would be silently wrong on the next one: the date range, and `date_text`,
     * which is a printed date rather than a label. The prayer times are not
     * here either because they were never on a template: a poster reads them
     * from `prayer_timings` for whatever range it covers, so copying a
     * template copies no times by construction.
     */
    public const INHERITED_ATTRIBUTES = [
        'title',
        'subtitle',
        'location_text',
        'footer_text',
        'columns',
        'header_background_color',
        'header_text_color',
        'body_text_color',
        'accent_text_color',
        'border_color',
        'text_colors',
        'display_options',
    ];

    /**
     * A copy of this template aimed at the period after it — unsaved, so the
     * caller may hand it to a form or store it directly.
     */
    public function copyForNextPeriod(): static
    {
        $copy = new static($this->only(self::INHERITED_ATTRIBUTES));

        // A month name is a date wearing a label's clothes: "Ramadan" printed
        // over April's rows is the copy being wrong in the one place nobody
        // proofreads. The layout choice that uses them is kept; the names go.
        $options = $copy->display_options ?? [];
        $options['day_label_month_primary'] = '';
        $options['day_label_month_secondary'] = '';
        $copy->display_options = $options;

        [$start, $end] = $this->nextPeriod();

        $copy->start_date = $start;
        $copy->end_date = $end;

        // "Rajab ends 01.08 – Shaaban begins 01.09" comes from the saved Hijri
        // month starts; without one in the new period the old wording stays.
        try {
            $copy->subtitle = (new HijriMonths)->changeCaption($start, $end) ?? $copy->subtitle;
        } catch (Throwable) {
            // No month-start table yet (not migrated): keep the copied subtitle.
        }

        // A draft, always. A copy that published itself would replace the
        // poster on the homepage with a month of empty rows.
        $copy->is_published = false;
        $copy->name = static::nextName($this->name, $start);

        return $copy;
    }

    /**
     * The range the copy should cover.
     *
     * A template covering exactly one calendar month gets the next whole
     * month, which is the ordinary case. Anything else — a Ramadan poster
     * straddling two months — keeps its shape and simply moves a month on,
     * because snapping it to a calendar month would throw away the range
     * somebody chose by hand.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    protected function nextPeriod(): array
    {
        $start = $this->start_date ? $this->start_date->copy() : Carbon::now()->startOfMonth();
        $end = $this->end_date ? $this->end_date->copy() : $start->copy()->endOfMonth();

        if ($start->isSameDay($start->copy()->startOfMonth()) && $end->isSameDay($end->copy()->endOfMonth()) && $start->isSameMonth($end)) {
            $next = $start->copy()->addMonthNoOverflow()->startOfMonth();

            return [$next, $next->copy()->endOfMonth()];
        }

        return [
            $start->copy()->addMonthNoOverflow(),
            $end->copy()->addMonthNoOverflow(),
        ];
    }

    /**
     * Name the copy after the month it covers, replacing a month already on
     * the end of the name rather than stacking a second one — otherwise
     * duplicating twice gives "Timetable — Apr 2026 — May 2026".
     */
    protected static function nextName(?string $name, Carbon $start): string
    {
        $base = trim(preg_replace('/\s*[—–-]\s*[A-Z][a-z]{2}\s+\d{4}\s*$/u', '', (string) $name) ?? '');
        $base = $base !== '' ? $base : 'Prayer poster';

        return $base.' — '.$start->format('M Y');
    }
}
