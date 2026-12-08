<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class HijriCalendar
{
    public const MONTH_NAMES = [
        1 => 'Muharram',
        2 => 'Safar',
        3 => 'Rabi al-Awwal',
        4 => 'Rabi al-Thani',
        5 => 'Jumada al-Ula',
        6 => 'Jumada al-Akhirah',
        7 => 'Rajab',
        8 => 'Shaaban',
        9 => 'Ramadan',
        10 => 'Shawwal',
        11 => 'Dhul Qadah',
        12 => 'Dhul Hijjah',
    ];

    public static function fromGregorian(CarbonInterface $date): array
    {
        $jd = self::gregorianToJulianDay(
            (int) $date->format('Y'),
            (int) $date->format('m'),
            (int) $date->format('d'),
        );

        $l = $jd - 1948440 + 10632;
        $n = (int) floor(($l - 1) / 10631);
        $l = $l - 10631 * $n + 354;
        $j = ((int) floor((10985 - $l) / 5316)) * ((int) floor((50 * $l) / 17719))
            + ((int) floor($l / 5670)) * ((int) floor((43 * $l) / 15238));
        $l = $l - ((int) floor((30 - $j) / 15)) * ((int) floor((17719 * $j) / 50))
            - ((int) floor($j / 16)) * ((int) floor((15238 * $j) / 43)) + 29;

        $month = (int) floor((24 * $l) / 709);
        $day = $l - (int) floor((709 * $month) / 24);
        $year = 30 * $n + $j - 30;

        return [
            'year' => $year,
            'month' => $month,
            'day' => $day,
            'month_name' => self::MONTH_NAMES[$month] ?? null,
            'label' => self::formatLabel($day, self::MONTH_NAMES[$month] ?? null, $year),
        ];
    }

    public static function fromHijriParts(int $year, int $month, int $day, ?array $monthNames = null): array
    {
        $jd = self::hijriToJulianDay($year, $month, $day);

        return self::fromJulianDay($jd, $monthNames);
    }

    public static function shiftDays(int $year, int $month, int $day, int $days, ?array $monthNames = null): array
    {
        $jd = self::hijriToJulianDay($year, $month, $day) + $days;

        return self::fromJulianDay($jd, $monthNames);
    }

    /**
     * The Gregorian date of a Hijri date by the arithmetic calendar: an
     * estimate, since the real month start follows the announced moon sighting.
     */
    public static function toGregorian(int $year, int $month, int $day): CarbonImmutable
    {
        // Julian day to Gregorian (Fliegel & Van Flandern).
        $l = self::hijriToJulianDay($year, $month, $day) + 68569;
        $n = intdiv(4 * $l, 146097);
        $l -= intdiv(146097 * $n + 3, 4);
        $i = intdiv(4000 * ($l + 1), 1461001);
        $l = $l - intdiv(1461 * $i, 4) + 31;
        $j = intdiv(80 * $l, 2447);
        $d = $l - intdiv(2447 * $j, 80);
        $l = intdiv($j, 11);
        $m = $j + 2 - 12 * $l;
        $y = 100 * ($n - 49) + $i + $l;

        return CarbonImmutable::create($y, $m, $d)->startOfDay();
    }

    public static function formatLabel(int|string|null $day, ?string $monthName, int|string|null $year): string
    {
        return trim(implode(' ', array_filter([(string) $day, $monthName, $year ? (string) $year : null, 'AH'])));
    }

    protected static function fromJulianDay(int $jd, ?array $monthNames = null): array
    {
        $year = (int) floor((30 * ($jd - 1948440) + 10646) / 10631);
        $month = min(12, (int) ceil(($jd - (29 + self::hijriToJulianDay($year, 1, 1))) / 29.5) + 1);
        $day = $jd - self::hijriToJulianDay($year, $month, 1) + 1;
        $resolvedMonthNames = $monthNames ?: self::MONTH_NAMES;
        $monthName = $resolvedMonthNames[$month] ?? self::MONTH_NAMES[$month] ?? null;

        return [
            'year' => $year,
            'month' => $month,
            'day' => $day,
            'month_name' => $monthName,
            'label' => self::formatLabel($day, $monthName, $year),
        ];
    }

    protected static function hijriToJulianDay(int $year, int $month, int $day): int
    {
        return (int) floor((11 * $year + 3) / 30)
            + 354 * $year
            + 30 * $month
            - (int) floor(($month - 1) / 2)
            + $day
            + 1948440
            - 385;
    }

    protected static function gregorianToJulianDay(int $year, int $month, int $day): int
    {
        if ($month <= 2) {
            $year--;
            $month += 12;
        }

        $a = (int) floor($year / 100);
        $b = 2 - $a + (int) floor($a / 4);

        return (int) floor(365.25 * ($year + 4716))
            + (int) floor(30.6001 * ($month + 1))
            + $day + $b - 1524;
    }
}
