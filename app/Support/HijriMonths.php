<?php

namespace App\Support;

use App\Models\HijriMonthStart;
use App\Models\PrayerTiming;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/**
 * Hijri dates counted from the month starts the mosque has entered.
 *
 * A month begins on the day it was announced, which the arithmetic calendar
 * can only guess at (it is often a day out). With the start of each month
 * saved, every day in between follows: day 1 on the start, and the month ends
 * the day before the next one begins. Where no start is saved the arithmetic
 * calendar stands in, so nothing is left blank.
 */
class HijriMonths
{
    /** @var Collection<string, HijriMonthStart>|null keyed "year-month" */
    protected ?Collection $saved = null;

    public static function key(int $year, int $month): string
    {
        return $year.'-'.$month;
    }

    /** @return array{0: int, 1: int} */
    public static function next(int $year, int $month): array
    {
        return $month === 12 ? [$year + 1, 1] : [$year, $month + 1];
    }

    /** @return array{0: int, 1: int} */
    public static function previous(int $year, int $month): array
    {
        return $month === 1 ? [$year - 1, 12] : [$year, $month - 1];
    }

    public static function name(int $month): string
    {
        return HijriCalendar::MONTH_NAMES[$month] ?? (string) $month;
    }

    public static function estimateStart(int $year, int $month): CarbonImmutable
    {
        return HijriCalendar::toGregorian($year, $month, 1);
    }

    /** @return Collection<string, HijriMonthStart> */
    public function saved(): Collection
    {
        // Before the migration has run (a fresh deploy), estimates stand in
        // rather than every page that shows a Hijri date failing.
        if ($this->saved === null && ! Schema::hasTable('hijri_month_starts')) {
            return $this->saved = collect();
        }

        return $this->saved ??= HijriMonthStart::query()
            ->orderBy('starts_on')
            ->get()
            ->keyBy(fn (HijriMonthStart $s) => self::key($s->hijri_year, $s->hijri_month));
    }

    public function forget(): void
    {
        $this->saved = null;
    }

    /** The saved start if there is one, else the estimate. */
    public function startOf(int $year, int $month): CarbonImmutable
    {
        return $this->saved()->get(self::key($year, $month))?->starts_on
            ?? self::estimateStart($year, $month);
    }

    /**
     * How long a month runs: up to the next month's start, held to 29 or 30
     * days so a missing or mistyped neighbour cannot stretch it.
     */
    public function lengthOf(int $year, int $month): int
    {
        [$nextYear, $nextMonth] = self::next($year, $month);
        $days = (int) $this->startOf($year, $month)->diffInDays($this->startOf($nextYear, $nextMonth));

        return max(29, min(30, $days));
    }

    /**
     * The Hijri date of a Gregorian day, as year, month, day and month name.
     */
    public function resolve(CarbonInterface $date): array
    {
        $date = CarbonImmutable::parse($date->toDateString());

        $start = $this->saved()
            ->filter(fn (HijriMonthStart $s) => $s->starts_on->lessThanOrEqualTo($date))
            ->last();

        if ($start) {
            $day = (int) $start->starts_on->diffInDays($date) + 1;

            if ($day <= $this->lengthOf($start->hijri_year, $start->hijri_month)) {
                return [
                    'year' => $start->hijri_year,
                    'month' => $start->hijri_month,
                    'day' => $day,
                    'month_name' => self::name($start->hijri_month),
                ];
            }
        }

        $hijri = HijriCalendar::fromGregorian($date);

        return [
            'year' => $hijri['year'],
            'month' => $hijri['month'],
            'day' => $hijri['day'],
            'month_name' => $hijri['month_name'],
        ];
    }

    /**
     * Every Hijri month that is running at some point in a Gregorian year:
     * the one under way on 1 January and each one that begins during the year.
     *
     * @return list<array{year: int, month: int, name: string, starts_on: CarbonImmutable, estimate: CarbonImmutable, saved: bool}>
     */
    public function monthsForGregorianYear(int $year): array
    {
        $first = HijriCalendar::fromGregorian(CarbonImmutable::create($year, 1, 1));
        [$y, $m] = [$first['year'], $first['month']];

        // The estimate can put 1 January a day into the next month when the
        // saved start says otherwise; step back so that month is listed too.
        if ($this->startOf($y, $m)->greaterThan(CarbonImmutable::create($year, 1, 1))) {
            [$y, $m] = self::previous($y, $m);
        }

        $months = [];
        $lastDay = CarbonImmutable::create($year, 12, 31);

        while ($this->startOf($y, $m)->lessThanOrEqualTo($lastDay)) {
            $months[] = [
                'year' => $y,
                'month' => $m,
                'name' => self::name($m),
                'starts_on' => $this->startOf($y, $m),
                'estimate' => self::estimateStart($y, $m),
                'saved' => $this->saved()->has(self::key($y, $m)),
            ];

            [$y, $m] = self::next($y, $m);
        }

        return $months;
    }

    /**
     * Rewrite the Hijri date of every timetable day in a range from the saved
     * starts. The free-text label override is cleared so the date shown is the
     * one counted here, not an old hand-typed one.
     *
     * @return int how many days changed
     */
    public function applyToTimings(CarbonInterface $from, CarbonInterface $to): int
    {
        $changed = 0;

        PrayerTiming::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('date')
            ->each(function (PrayerTiming $timing) use (&$changed) {
                $hijri = $this->resolve($timing->date);

                $timing->fill([
                    'hijri_year' => $hijri['year'],
                    'hijri_month' => $hijri['month'],
                    'hijri_day' => $hijri['day'],
                    'hijri_month_name' => $hijri['month_name'],
                    'hijri_label' => null,
                ]);

                if ($timing->isDirty()) {
                    $timing->save();
                    $changed++;
                }
            });

        return $changed;
    }

    /**
     * "Rajab begins 12.10" for a poster covering a period, from the first
     * month that starts inside it: "Jumada al-Akhirah ends 12.09 – Rajab begins 12.10".
     * Null when no saved month starts in the period.
     */
    public function changeCaption(CarbonInterface $from, CarbonInterface $to): ?string
    {
        $from = CarbonImmutable::parse($from->toDateString());
        $to = CarbonImmutable::parse($to->toDateString());

        $start = $this->saved()->first(
            fn (HijriMonthStart $s) => $s->starts_on->betweenIncluded($from, $to)
        );

        if (! $start) {
            return null;
        }

        [, $previousMonth] = self::previous($start->hijri_year, $start->hijri_month);

        return sprintf(
            '%s ends %s – %s begins %s',
            self::name($previousMonth),
            $start->starts_on->subDay()->format('m.d'),
            self::name($start->hijri_month),
            $start->starts_on->format('m.d'),
        );
    }
}
