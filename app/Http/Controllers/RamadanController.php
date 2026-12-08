<?php

namespace App\Http\Controllers;

use App\Models\PrayerTiming;
use App\Support\HijriMonths;
use App\Support\RamadanPoster;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

/**
 * The Ramadan page: when it starts, how far along it is, and suhoor and iftar
 * for every day. Dates come from the mosque's Hijri month starts (an estimate
 * until the admin saves the announced start); times come from its own prayer
 * timetable, so nothing here is invented.
 */
class RamadanController extends Controller
{
    public const RAMADAN = 9;

    public function __invoke(HijriMonths $months)
    {
        // The mosque's local date, as a plain date like the Hijri month starts.
        $tz = config('mosque.timezone');
        $today = CarbonImmutable::parse(CarbonImmutable::now($tz)->toDateString());
        $season = self::season($months, $today);

        $timings = PrayerTiming::query()
            ->whereDate('date', '>=', $season['start']->toDateString())
            ->whereDate('date', '<', $season['eid']->toDateString())
            ->get()
            ->keyBy(fn (PrayerTiming $t) => $t->date->toDateString());

        $days = collect(CarbonPeriod::create($season['start'], $season['eid']->subDay()))
            ->values()
            ->map(function ($date, int $i) use ($timings, $today, $tz) {
                $date = CarbonImmutable::parse($date->toDateString());
                $timing = $timings->get($date->toDateString());
                $iftar = self::hm($timing?->maghrib);

                return [
                    'number' => $i + 1,
                    'date' => $date,
                    'is_today' => $date->equalTo($today),
                    'last_ten' => $i + 1 >= 21,
                    'suhoor_ends' => self::hm($timing?->fajr),
                    'iftar' => $iftar,
                    // A real instant in the mosque's timezone, for the live countdown.
                    'iftar_at' => $iftar ? CarbonImmutable::parse($date->toDateString().' '.$iftar, $tz)->toIso8601String() : null,
                    'fast_minutes' => self::minutesBetween($timing?->fajr, $timing?->maghrib),
                ];
            });

        $focus = $season['in_ramadan']
            ? $days->firstWhere('is_today', true)
            : $days->first();

        return view('ramadan', [
            'season' => $season,
            'days' => $days,
            'focus' => $focus,
            'hasTimes' => $days->contains(fn ($d) => $d['iftar'] !== null),
            'today' => $today,
        ]);
    }

    /**
     * The timetable as a poster SVG, for the preview and the PNG/PDF download:
     * ?prayers=all for every prayer, otherwise suhoor and iftar only.
     */
    public function poster(Request $request, HijriMonths $months)
    {
        $today = CarbonImmutable::parse(CarbonImmutable::now(config('mosque.timezone'))->toDateString());
        $payload = RamadanPoster::payload(self::season($months, $today), $request->query('prayers') === 'all');

        abort_unless($payload, 404);

        return response()
            ->view('admin.prayer-posters.svg', $payload)
            ->header('Content-Type', 'image/svg+xml; charset=UTF-8');
    }

    /**
     * The Ramadan that is running, or else the next one, with its start and
     * Eid al-Fitr, whether each is confirmed, and where today falls.
     *
     * @return array{year: int, start: CarbonImmutable, eid: CarbonImmutable, start_confirmed: bool, eid_confirmed: bool, in_ramadan: bool, days_until: int, day_number: ?int, length: int}
     */
    public static function season(HijriMonths $months, CarbonImmutable $today): array
    {
        $hijri = $months->resolve($today);
        $year = $hijri['month'] <= self::RAMADAN ? $hijri['year'] : $hijri['year'] + 1;

        $start = $months->startOf($year, self::RAMADAN);
        $eid = $start->addDays($months->lengthOf($year, self::RAMADAN));

        // Past this year's Eid already (the estimate can lag a saved start).
        if ($today->greaterThanOrEqualTo($eid)) {
            $year++;
            $start = $months->startOf($year, self::RAMADAN);
            $eid = $start->addDays($months->lengthOf($year, self::RAMADAN));
        }

        $saved = $months->saved();
        $inRamadan = $today->greaterThanOrEqualTo($start) && $today->lessThan($eid);

        return [
            'year' => $year,
            'start' => $start,
            'eid' => $eid,
            'start_confirmed' => $saved->has(HijriMonths::key($year, self::RAMADAN)),
            'eid_confirmed' => $saved->has(HijriMonths::key($year, self::RAMADAN + 1)),
            'in_ramadan' => $inRamadan,
            'days_until' => $inRamadan ? 0 : (int) $today->diffInDays($start),
            'day_number' => $inRamadan ? (int) $start->diffInDays($today) + 1 : null,
            'length' => (int) $start->diffInDays($eid),
        ];
    }

    protected static function hm(?string $time): ?string
    {
        return $time ? substr($time, 0, 5) : null;
    }

    protected static function minutesBetween(?string $from, ?string $to): ?int
    {
        if (! $from || ! $to) {
            return null;
        }

        [$fh, $fm] = array_map('intval', explode(':', $from));
        [$th, $tm] = array_map('intval', explode(':', $to));

        $minutes = ($th * 60 + $tm) - ($fh * 60 + $fm);

        return $minutes > 0 ? $minutes : null;
    }
}
