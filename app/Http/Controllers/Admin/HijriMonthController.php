<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HijriMonthStart;
use App\Models\PrayerTiming;
use App\Support\HijriMonths;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * One date per Hijri month, the day it began. The timetable's Hijri dates are
 * counted from these.
 */
class HijriMonthController extends Controller
{
    public function index(Request $request, HijriMonths $hijriMonths)
    {
        $year = (int) $request->query('year', now(config('mosque.timezone'))->year);
        $year = max(2020, min(2100, $year));

        $months = collect($hijriMonths->monthsForGregorianYear($year))->map(function (array $month) {
            // What the timetable says on that day today, so a month that is
            // out of step shows before anything is saved.
            $timing = PrayerTiming::query()->whereDate('date', $month['starts_on']->toDateString())->first();

            return $month + ['timetable' => $timing ? ($timing->hijriDisplay() ?: 'Not set') : null];
        });

        return view('admin.hijri-months.index', [
            'year' => $year,
            'months' => $months,
        ]);
    }

    public function update(Request $request, HijriMonths $hijriMonths)
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2020,2100'],
            'months' => ['required', 'array', 'min:1'],
            'months.*.hijri_year' => ['required', 'integer', 'between:1300,1700'],
            'months.*.hijri_month' => ['required', 'integer', 'between:1,12'],
            'months.*.starts_on' => ['required', 'date'],
        ]);

        $rows = collect($validated['months'])
            ->map(fn (array $row) => [
                'hijri_year' => (int) $row['hijri_year'],
                'hijri_month' => (int) $row['hijri_month'],
                'starts_on' => CarbonImmutable::parse($row['starts_on'])->startOfDay(),
            ])
            ->sortBy('starts_on')
            ->values();

        // A Hijri month is 29 or 30 days. Anything else is a typo, and saving it
        // would shift every following day of the timetable.
        $errors = [];
        foreach ($rows as $i => $row) {
            if ($i === 0) {
                continue;
            }

            $previous = $rows[$i - 1];
            $days = (int) $previous['starts_on']->diffInDays($row['starts_on']);

            if ($days < 29 || $days > 30) {
                $errors[] = sprintf(
                    '%s would be %d days long (%s to %s). A Hijri month is 29 or 30 days.',
                    HijriMonths::name($previous['hijri_month']),
                    $days,
                    $previous['starts_on']->format('d M Y'),
                    $row['starts_on']->subDay()->format('d M Y'),
                );
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['months' => $errors]);
        }

        $changed = DB::transaction(function () use ($rows, $hijriMonths) {
            foreach ($rows as $row) {
                // Free the date first: a start moved onto a neighbour's old
                // date would otherwise trip the unique index mid-save.
                HijriMonthStart::query()
                    ->whereDate('starts_on', $row['starts_on']->toDateString())
                    ->where(fn ($q) => $q
                        ->where('hijri_year', '!=', $row['hijri_year'])
                        ->orWhere('hijri_month', '!=', $row['hijri_month']))
                    ->delete();

                HijriMonthStart::query()->updateOrCreate(
                    ['hijri_year' => $row['hijri_year'], 'hijri_month' => $row['hijri_month']],
                    ['starts_on' => $row['starts_on']->toDateString()],
                );
            }

            $hijriMonths->forget();

            $last = $rows->last();
            $to = $last['starts_on']->addDays($hijriMonths->lengthOf($last['hijri_year'], $last['hijri_month']) - 1);

            return $hijriMonths->applyToTimings($rows->first()['starts_on'], $to);
        });

        return redirect()
            ->route('admin.hijri-months.index', ['year' => $validated['year']])
            ->with('status', sprintf('Saved %d month starts. %d timetable days got a new Hijri date.', $rows->count(), $changed));
    }
}
