<?php

namespace App\Support;

use App\Models\PrayerPosterTemplate;
use App\Models\PrayerTiming;
use Carbon\CarbonImmutable;

/**
 * The Ramadan timetable as a printable poster: the same SVG as the monthly
 * posters, dressed by the mosque's latest published poster so its colours,
 * place name and footer are set in one place in admin. Times come from the
 * prayer timetable like everything else; nothing is stored here.
 */
class RamadanPoster
{
    /**
     * The payload for the poster SVG, or null while the timetable has no
     * days in this Ramadan.
     *
     * @param  array{year: int, start: CarbonImmutable, eid: CarbonImmutable, start_confirmed: bool, eid_confirmed: bool}  $season
     */
    public static function payload(array $season, bool $allPrayers): ?array
    {
        $start = $season['start'];
        $lastDay = $season['eid']->subDay();

        $hasTimes = PrayerTiming::query()
            ->whereDate('date', '>=', $start->toDateString())
            ->whereDate('date', '<=', $lastDay->toDateString())
            ->exists();

        if (! $hasTimes) {
            return null;
        }

        $style = PrayerPosterTemplate::query()->where('is_published', true)->latest('updated_at')->first()
            ?? PrayerPosterTemplate::query()->latest('updated_at')->first()
            ?? PrayerPosterBuilder::blankTemplate();

        $template = new PrayerPosterTemplate($style->only(PrayerPosterTemplate::INHERITED_ATTRIBUTES));
        $template->name = 'Ramadan '.$season['year'];
        $template->start_date = $start;
        $template->end_date = $lastDay;
        $template->title = __('ui.ramadan.poster_title', ['year' => $season['year']]);
        $template->subtitle = __('ui.ramadan.poster_subtitle');
        $template->date_text = self::dateLine($season);
        $template->columns = self::columns($style, $allPrayers);

        $payload = PrayerPosterBuilder::posterData($template);
        $compact = ($payload['displayOptions']['day_label_layout'] ?? null) === 'hijri_miladi_compact';

        $payload['columns'] = $payload['columns']->map(function (array $column) {
            if ($column['key'] === 'day_label') {
                $column['label'] = __('ui.ramadan.poster_day_col');
            }

            return $column;
        });

        // The day of Ramadan leads each row, counted from the start the page
        // uses, so the poster and the table on the page always agree.
        $payload['rows'] = $payload['rows']->map(function (array $row) use ($start, $compact) {
            if (! $row['date']) {
                return $row;
            }

            $day = (int) $start->diffInDays(CarbonImmutable::parse($row['date']->toDateString())) + 1;

            if ($compact) {
                $row['presentation']['day_label_compact_parts']['hijri_day'] = str_pad((string) $day, 2, '0', STR_PAD_LEFT);
            } else {
                $row['values']['day_label'] = $day.' · '.($row['values']['day_label'] ?? '');
            }

            return $row;
        });

        return $payload;
    }

    /**
     * The poster's own column order and colours, with only the columns the
     * reader asked for: suhoor and iftar, or every prayer the poster shows.
     */
    protected static function columns(PrayerPosterTemplate $style, bool $allPrayers): array
    {
        return collect(PrayerPosterBuilder::normalizedColumns($style->columns))
            ->map(function (array $column) use ($allPrayers) {
                $key = $column['key'];

                if ($allPrayers) {
                    // Notes and special days belong to the month they were written for.
                    $column['enabled'] = in_array($key, ['fajr', 'maghrib', 'day_label'], true)
                        || ($column['enabled'] && in_array($key, ['sunrise', 'dhuhr', 'asr', 'isha'], true));
                } else {
                    $column['enabled'] = in_array($key, ['day_label', 'fajr', 'maghrib'], true);
                }

                // Fajr and Maghrib stand out and say what they mean for the fast,
                // in full when they are alone, shorter beside every prayer.
                if ($key === 'fajr' || $key === 'maghrib') {
                    $column['accent'] = true;
                    $column['label'] = __($allPrayers
                        ? "ui.ramadan.poster_{$key}_short"
                        : ($key === 'fajr' ? 'ui.ramadan.suhoor_ends' : 'ui.ramadan.iftar'));
                }

                return $column;
            })
            ->all();
    }

    protected static function dateLine(array $season): string
    {
        $line = __('ui.ramadan.poster_dates', [
            'from' => $season['start']->format('d.m.Y'),
            'to' => $season['eid']->subDay()->format('d.m.Y'),
            'eid' => $season['eid']->format('d.m.Y'),
        ]);

        if (! $season['start_confirmed'] || ! $season['eid_confirmed']) {
            $line .= ' ('.mb_strtolower(__('ui.ramadan.expected')).')';
        }

        return $line;
    }
}
