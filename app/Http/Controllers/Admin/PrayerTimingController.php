<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrayerTiming;
use App\Support\HijriCalendar;
use App\Support\HijriMonths;
use App\Support\PrayerTimeGenerator;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrayerTimingController extends Controller
{
    public function __construct(
        protected PrayerTimeGenerator $generator,
    ) {
    }

    public function index(Request $request)
    {
        $selectedYear = (int) ($request->integer('year') ?: now()->year);
        $selectedMonth = max(1, min(12, (int) ($request->integer('month') ?: now()->month)));
        $selectedDate = CarbonImmutable::create($selectedYear, $selectedMonth, 1);

        $monthTimings = PrayerTiming::query()
            ->whereYear('date', $selectedYear)
            ->whereMonth('date', $selectedMonth)
            ->orderBy('date')
            ->get();

        $years = PrayerTiming::query()
            ->selectRaw('distinct year(date) as year')
            ->orderBy('year')
            ->pluck('year')
            ->filter()
            ->values();

        if ($years->isEmpty()) {
            $years = collect([now()->year]);
        }

        return view('admin.prayer-timings.index', [
            'monthTimings' => $monthTimings,
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'selectedDate' => $selectedDate,
            'years' => $years,
            'generatorDefaults' => $this->generatorDefaults($selectedYear),
        ]);
    }

    public function generateYear(Request $request)
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'timezone' => ['required', 'timezone'],
            'fajr_angle' => ['required', 'numeric', 'between:1,30'],
            'isha_angle' => ['required', 'numeric', 'between:1,30'],
            'asr_method' => ['required', 'in:standard,hanafi'],
            'offsets.fajr' => ['nullable', 'integer', 'between:-180,180'],
            'offsets.sunrise' => ['nullable', 'integer', 'between:-180,180'],
            'offsets.dhuhr' => ['nullable', 'integer', 'between:-180,180'],
            'offsets.asr' => ['nullable', 'integer', 'between:-180,180'],
            'offsets.maghrib' => ['nullable', 'integer', 'between:-180,180'],
            'offsets.isha' => ['nullable', 'integer', 'between:-180,180'],
            'preserve_manual_overrides' => ['nullable', 'boolean'],
        ]);

        $settings = [
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
            'timezone' => $validated['timezone'],
            'fajr_angle' => (float) $validated['fajr_angle'],
            'isha_angle' => (float) $validated['isha_angle'],
            'asr_method' => $validated['asr_method'],
            'offsets' => collect($validated['offsets'] ?? [])
                ->map(fn ($value) => (int) $value)
                ->all(),
        ];

        $year = (int) $validated['year'];
        $preserveManual = $request->boolean('preserve_manual_overrides', true);
        $created = 0;
        $updated = 0;
        $skipped = 0;

        // Hijri dates follow the month starts saved under Hijri Months; the
        // arithmetic calendar only fills in where none has been entered.
        $hijriMonths = new HijriMonths;

        DB::transaction(function () use ($year, $settings, $preserveManual, $hijriMonths, &$created, &$updated, &$skipped) {
            $date = CarbonImmutable::create($year, 1, 1);
            $end = $date->endOfYear();

            while ($date->lte($end)) {
                $generatedTimes = $this->generator->generateDay($date, $settings);
                $hijri = $hijriMonths->resolve($date);
                $existing = PrayerTiming::query()->whereDate('date', $date->toDateString())->first();

                if ($existing && $preserveManual && $existing->is_manual_override) {
                    $existing->update([
                        'hijri_year' => $hijri['year'],
                        'hijri_month' => $hijri['month'],
                        'hijri_day' => $hijri['day'],
                        'hijri_month_name' => $hijri['month_name'],
                        'generated_year' => $year,
                    ]);
                    $skipped++;
                    $date = $date->addDay();
                    continue;
                }

                $payload = array_merge($generatedTimes, [
                    'day_label' => $date->format('D - d M'),
                    'hijri_year' => $hijri['year'],
                    'hijri_month' => $hijri['month'],
                    'hijri_day' => $hijri['day'],
                    'hijri_month_name' => $hijri['month_name'],
                    'generated_year' => $year,
                    'is_manual_override' => false,
                    'hijri_label' => $existing?->hijri_label,
                    'special_label' => $existing?->special_label,
                    'jumuah' => $existing?->jumuah,
                    'notes' => $existing?->notes,
                ]);

                $timing = PrayerTiming::query()->updateOrCreate(
                    ['date' => $date->toDateString()],
                    $payload,
                );

                $timing->wasRecentlyCreated ? $created++ : $updated++;
                $date = $date->addDay();
            }
        });

        return redirect()
            ->route('admin.prayer-timings.index', ['year' => $year, 'month' => 1])
            ->with('status', "Generated {$year} prayer timings. Created {$created}, updated {$updated}, preserved {$skipped} manual days.");
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'update_mode' => ['required', 'in:shift,set'],
            'shift.fajr' => ['nullable', 'integer', 'between:-180,180'],
            'shift.sunrise' => ['nullable', 'integer', 'between:-180,180'],
            'shift.dhuhr' => ['nullable', 'integer', 'between:-180,180'],
            'shift.asr' => ['nullable', 'integer', 'between:-180,180'],
            'shift.maghrib' => ['nullable', 'integer', 'between:-180,180'],
            'shift.isha' => ['nullable', 'integer', 'between:-180,180'],
            'set.fajr' => ['nullable', 'date_format:H:i'],
            'set.sunrise' => ['nullable', 'date_format:H:i'],
            'set.dhuhr' => ['nullable', 'date_format:H:i'],
            'set.asr' => ['nullable', 'date_format:H:i'],
            'set.maghrib' => ['nullable', 'date_format:H:i'],
            'set.isha' => ['nullable', 'date_format:H:i'],
            'apply.day_label' => ['nullable', 'boolean'],
            'apply.hijri_label' => ['nullable', 'boolean'],
            'apply.special_label' => ['nullable', 'boolean'],
            'apply.jumuah' => ['nullable', 'boolean'],
            'apply.notes' => ['nullable', 'boolean'],
            'day_label' => ['nullable', 'string', 'max:255'],
            'hijri_label' => ['nullable', 'string', 'max:255'],
            'special_label' => ['nullable', 'string', 'max:255'],
            'jumuah' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string'],
            'mark_as_manual_override' => ['nullable', 'boolean'],
            'iqama_set' => ['nullable', 'array'],
            'iqama_set.*' => ['nullable', 'date_format:H:i'],
            'iqama_clear' => ['nullable', 'array'],
            'iqama_clear.*' => ['nullable', 'boolean'],
        ]);

        $query = PrayerTiming::query()
            ->whereBetween('date', [$validated['start_date'], $validated['end_date']])
            ->orderBy('date');

        $timings = $query->get();
        $updated = 0;
        $iqamaSkipped = 0;

        foreach ($timings as $timing) {
            $changes = [];

            foreach ($this->prayerFields() as $field) {
                if (($validated['update_mode'] ?? 'shift') === 'shift') {
                    $shift = data_get($validated, "shift.$field");

                    if ($shift !== null && $shift !== '') {
                        $changes[$field] = $this->shiftTime((string) $timing->{$field}, (int) $shift);
                    }
                } else {
                    $value = data_get($validated, "set.$field");

                    if ($value) {
                        $changes[$field] = $value;
                    }
                }
            }

            foreach (['day_label', 'hijri_label', 'special_label', 'notes'] as $field) {
                if ($request->boolean("apply.$field")) {
                    $changes[$field] = $validated[$field] ?? null;
                }
            }

            if ($request->boolean('apply.jumuah')) {
                $changes['jumuah'] = $validated['jumuah'] ?? null;
            }

            $this->syncFridayJumuahFromDhuhr($timing, $changes, $request->boolean('apply.jumuah'));

            // The azan columns above can be changed in the same run, so the
            // manual-override flag is decided before iqama is added: a fixed
            // congregation time says nothing about whether the azan was edited.
            $azanChanged = $changes !== [];

            foreach (PrayerTiming::IQAMA_PRAYERS as $prayer) {
                $column = 'iqama_'.$prayer;

                if ($request->boolean("iqama_clear.$prayer")) {
                    // Back under the offset rule, which is what null means.
                    $changes[$column] = null;

                    continue;
                }

                $fixed = data_get($validated, "iqama_set.$prayer");

                if (! $fixed) {
                    continue;
                }

                // A congregation cannot stand before its azan. A fixed winter
                // Isha that the range runs past (into spring, when Isha is
                // later) leaves those days on the default instead of showing
                // an impossible time on the board.
                if ($this->iqamaPrecedesAzan($fixed, $changes[$prayer] ?? $timing->{$prayer})) {
                    $iqamaSkipped++;

                    continue;
                }

                $changes[$column] = $fixed;
            }

            if ($changes === []) {
                continue;
            }

            if ($azanChanged) {
                $changes['is_manual_override'] = $request->boolean('mark_as_manual_override', true);
            }

            $timing->update($changes);
            $updated++;
        }

        $status = "Bulk update applied to {$updated} prayer timing rows.";

        if ($iqamaSkipped > 0) {
            $status .= " {$iqamaSkipped} iqama time(s) were not set because they fall before that day's azan; those days keep the default.";
        }

        return redirect()
            ->route('admin.prayer-timings.index', [
                'year' => Carbon::parse($validated['start_date'])->year,
                'month' => Carbon::parse($validated['start_date'])->month,
            ])
            ->with('status', $status);
    }

    public function bulkHijriUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'mode' => ['required', 'in:fill,shift'],
            'fill.hijri_year' => ['required_if:mode,fill', 'nullable', 'integer', 'min:1', 'max:3000'],
            'fill.hijri_month' => ['required_if:mode,fill', 'nullable', 'integer', 'between:1,12'],
            'fill.hijri_day' => ['required_if:mode,fill', 'nullable', 'integer', 'between:1,30'],
            'shift_days' => ['required_if:mode,shift', 'nullable', 'integer', 'between:-30,30', 'not_in:0'],
            'month_name_mode' => ['required', 'in:default,custom'],
            'custom_month_names' => ['nullable', 'string', 'max:2000'],
            'apply_hijri_label' => ['nullable', 'boolean'],
            'label_template' => ['nullable', 'string', 'max:255'],
            'mark_as_manual_override' => ['nullable', 'boolean'],
        ]);

        $validator->after(function ($validator) use ($request): void {
            $mode = $request->input('mode');
            $shiftDays = $request->input('shift_days');

            if ($mode !== 'shift' && $shiftDays !== null && $shiftDays !== '' && (int) $shiftDays !== 0) {
                $validator->errors()->add(
                    'shift_days',
                    'Please select "Shift existing Hijri dates" mode before using Shift Days.'
                );
            }
        });

        $validated = $validator->validate();

        $monthNames = $this->resolveHijriMonthNames(
            $validated['month_name_mode'],
            $validated['custom_month_names'] ?? null,
        );

        [$queryStartDate, $queryEndDate] = $this->resolveHijriUpdateRange(
            $validated['start_date'],
            $validated['end_date'],
            $validated['mode'],
        );

        $timings = PrayerTiming::query()
            ->whereBetween('date', [$queryStartDate, $queryEndDate])
            ->orderBy('date')
            ->get();

        $anchorDate = CarbonImmutable::parse($validated['start_date']);
        $anchorTiming = $timings->firstWhere(fn (PrayerTiming $timing) => $timing->date->toDateString() === $anchorDate->toDateString());
        $shiftedAnchorHijri = null;

        if ($validated['mode'] === 'shift') {
            $anchorHijri = $this->resolveTimingHijri($anchorTiming, $anchorDate);
            $shiftedAnchorHijri = HijriCalendar::shiftDays(
                (int) $anchorHijri['year'],
                (int) $anchorHijri['month'],
                (int) $anchorHijri['day'],
                (int) $validated['shift_days'],
                $monthNames,
            );
        }

        $updated = 0;

        foreach ($timings as $index => $timing) {
            if ($validated['mode'] === 'fill') {
                $hijri = HijriCalendar::shiftDays(
                    (int) $validated['fill']['hijri_year'],
                    (int) $validated['fill']['hijri_month'],
                    (int) $validated['fill']['hijri_day'],
                    $index,
                    $monthNames,
                );
            } else {
                $dayOffset = $anchorDate->diffInDays($timing->date, false);
                $hijri = HijriCalendar::shiftDays(
                    (int) $shiftedAnchorHijri['year'],
                    (int) $shiftedAnchorHijri['month'],
                    (int) $shiftedAnchorHijri['day'],
                    $dayOffset,
                    $monthNames,
                );
            }

            $changes = [
                'hijri_year' => $hijri['year'],
                'hijri_month' => $hijri['month'],
                'hijri_day' => $hijri['day'],
                'hijri_month_name' => $hijri['month_name'],
                'is_manual_override' => $request->boolean('mark_as_manual_override', true),
            ];

            if ($request->boolean('apply_hijri_label')) {
                $changes['hijri_label'] = $this->renderHijriLabel(
                    $validated['label_template'] ?? null,
                    $timing,
                    $hijri,
                );
            }

            $timing->update($changes);
            $updated++;
        }

        $verb = $validated['mode'] === 'fill'
            ? 'filled from the starting Hijri date'
            : 'shifted by '.$validated['shift_days'].' day(s) with neighboring month sync';

        return redirect()
            ->route('admin.prayer-timings.index', [
                'year' => Carbon::parse($validated['start_date'])->year,
                'month' => Carbon::parse($validated['start_date'])->month,
            ])
            ->with('status', "Hijri dates updated for {$updated} rows and {$verb}.");
    }

    public function updateMonth(Request $request)
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'month' => ['required', 'integer', 'between:1,12'],
            'rows' => ['required', 'array'],
            'rows.*.day_label' => ['nullable', 'string', 'max:255'],
            'rows.*.hijri_year' => ['nullable', 'integer', 'min:1', 'max:3000'],
            'rows.*.hijri_month' => ['nullable', 'integer', 'between:1,12'],
            'rows.*.hijri_day' => ['nullable', 'integer', 'between:1,30'],
            'rows.*.hijri_month_name' => ['nullable', 'string', 'max:255'],
            'rows.*.hijri_label' => ['nullable', 'string', 'max:255'],
            'rows.*.fajr' => ['required', 'date_format:H:i'],
            'rows.*.sunrise' => ['required', 'date_format:H:i'],
            'rows.*.dhuhr' => ['required', 'date_format:H:i'],
            'rows.*.asr' => ['required', 'date_format:H:i'],
            'rows.*.maghrib' => ['required', 'date_format:H:i'],
            'rows.*.isha' => ['required', 'date_format:H:i'],
            'rows.*.jumuah' => ['nullable', 'date_format:H:i'],
            // Blank is meaningful here: it means "follow config/mosque.php"
            // rather than "no congregation", so it is nullable, never required.
            'rows.*.iqama_fajr' => ['nullable', 'date_format:H:i'],
            'rows.*.iqama_dhuhr' => ['nullable', 'date_format:H:i'],
            'rows.*.iqama_asr' => ['nullable', 'date_format:H:i'],
            'rows.*.iqama_maghrib' => ['nullable', 'date_format:H:i'],
            'rows.*.iqama_isha' => ['nullable', 'date_format:H:i'],
            'rows.*.iqama_jumuah' => ['nullable', 'date_format:H:i'],
            'rows.*.special_label' => ['nullable', 'string', 'max:255'],
            'rows.*.notes' => ['nullable', 'string'],
        ]);

        $rows = collect($validated['rows']);
        $timings = PrayerTiming::query()->whereIn('id', $rows->keys())->get()->keyBy('id');
        $updated = 0;

        foreach ($rows as $id => $row) {
            $timing = $timings->get((int) $id);

            if (! $timing) {
                continue;
            }

            $timing->update(array_merge(
                $this->sanitizeTimingPayload($row),
                ['is_manual_override' => true],
            ));

            $updated++;
        }

        return redirect()
            ->route('admin.prayer-timings.index', ['year' => $validated['year'], 'month' => $validated['month']])
            ->with('status', "Saved {$updated} daily prayer timing rows for ".$this->monthName((int) $validated['month']).' '.$validated['year'].'.');
    }

    public function downloadTemplate(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([$this->spreadsheetColumns()], null, 'A1');
        $sheet->fromArray([[
            now()->toDateString(), 'Sat - 28 Mar', 1447, 10, 8, 'Shawwal', now()->year, '',
            '05:10', '06:45', '12:28', '15:40', '18:12', '19:45',
            '', '', '13:15', 'Iqamah 10 minutes after adhan', 'yes',
        ]], null, 'A2');

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'prayer-timing-template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function export(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([$this->spreadsheetColumns()], null, 'A1');

        $row = 2;
        foreach (PrayerTiming::query()->orderBy('date')->get() as $timing) {
            $sheet->fromArray([[
                $timing->date->format('Y-m-d'),
                $timing->day_label,
                $timing->hijri_year,
                $timing->hijri_month,
                $timing->hijri_day,
                $timing->hijri_month_name,
                $timing->generated_year,
                $timing->hijri_label,
                substr((string) $timing->fajr, 0, 5),
                substr((string) $timing->sunrise, 0, 5),
                substr((string) $timing->dhuhr, 0, 5),
                substr((string) $timing->asr, 0, 5),
                substr((string) $timing->maghrib, 0, 5),
                substr((string) $timing->isha, 0, 5),
                $timing->special_label,
                $timing->notes,
                substr((string) $timing->jumuah, 0, 5),
                $timing->is_manual_override ? 'yes' : 'no',
            ]], null, 'A'.$row);
            $row++;
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'prayer-timings-export.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'timings_file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        $sheet = IOFactory::load($request->file('timings_file')->getRealPath())->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);
        $headers = collect(array_shift($rows))
            ->mapWithKeys(fn ($value, $column) => [strtolower(trim((string) $value)) => $column]);

        $created = 0;
        $updated = 0;

        foreach ($rows as $row) {
            $date = $this->normalizeDate($row[$headers['date'] ?? 'A'] ?? null);

            if (! $date) {
                continue;
            }

            $generatedYear = $this->normalizeInteger($row[$headers['generated_year'] ?? 'G'] ?? null);
            $isManualOverride = $this->normalizeBoolean($row[$headers['is_manual_override'] ?? 'R'] ?? null);

            $payload = [
                'day_label' => trim((string) ($row[$headers['day_label'] ?? 'B'] ?? '')) ?: null,
                'hijri_year' => $this->normalizeInteger($row[$headers['hijri_year'] ?? 'C'] ?? null),
                'hijri_month' => $this->normalizeInteger($row[$headers['hijri_month'] ?? 'D'] ?? null),
                'hijri_day' => $this->normalizeInteger($row[$headers['hijri_day'] ?? 'E'] ?? null),
                'hijri_month_name' => trim((string) ($row[$headers['hijri_month_name'] ?? 'F'] ?? '')) ?: null,
                'generated_year' => $generatedYear ?: Carbon::parse($date)->year,
                'hijri_label' => trim((string) ($row[$headers['hijri_label'] ?? 'H'] ?? '')) ?: null,
                'fajr' => $this->normalizeTime($row[$headers['fajr'] ?? 'I'] ?? null),
                'sunrise' => $this->normalizeTime($row[$headers['sunrise'] ?? 'J'] ?? null),
                'dhuhr' => $this->normalizeTime($row[$headers['dhuhr'] ?? 'K'] ?? null),
                'asr' => $this->normalizeTime($row[$headers['asr'] ?? 'L'] ?? null),
                'maghrib' => $this->normalizeTime($row[$headers['maghrib'] ?? 'M'] ?? null),
                'isha' => $this->normalizeTime($row[$headers['isha'] ?? 'N'] ?? null),
                'special_label' => trim((string) ($row[$headers['special_label'] ?? 'O'] ?? '')) ?: null,
                'notes' => trim((string) ($row[$headers['notes'] ?? 'P'] ?? '')) ?: null,
                'jumuah' => $this->normalizeTime($row[$headers['jumuah'] ?? 'Q'] ?? null),
                'is_manual_override' => $isManualOverride ?? true,
            ];

            if (collect($payload)->only($this->prayerFields())->contains(fn ($value) => ! $value)) {
                continue;
            }

            $existing = PrayerTiming::query()->whereDate('date', $date)->exists();
            PrayerTiming::query()->updateOrCreate(['date' => $date], $payload);
            $existing ? $updated++ : $created++;
        }

        return back()->with('status', "Prayer timings imported. Created {$created}, updated {$updated}.");
    }

    public function create()
    {
        return view('admin.prayer-timings.form', ['timing' => new PrayerTiming()]);
    }

    public function store(Request $request)
    {
        $timing = PrayerTiming::query()->create(array_merge(
            $this->validatedData($request),
            ['is_manual_override' => true],
        ));

        return redirect()->route('admin.prayer-timings.edit', $timing)->with('status', 'Prayer timing created.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.prayer-timings.edit', $id);
    }

    public function edit(PrayerTiming $prayer_timing)
    {
        return view('admin.prayer-timings.form', ['timing' => $prayer_timing]);
    }

    public function update(Request $request, PrayerTiming $prayer_timing)
    {
        $prayer_timing->update(array_merge(
            $this->validatedData($request, $prayer_timing),
            ['is_manual_override' => true],
        ));

        return back()->with('status', 'Prayer timing updated.');
    }

    public function destroy(PrayerTiming $prayer_timing)
    {
        $prayer_timing->delete();

        return redirect()->route('admin.prayer-timings.index')->with('status', 'Prayer timing deleted.');
    }

    protected function validatedData(Request $request, ?PrayerTiming $timing = null): array
    {
        return $this->sanitizeTimingPayload($request->validate([
            'date' => ['required', 'date', 'unique:prayer_timings,date'.($timing ? ','.$timing->id : '')],
            'day_label' => ['nullable', 'string', 'max:255'],
            'hijri_year' => ['nullable', 'integer', 'min:1', 'max:3000'],
            'hijri_month' => ['nullable', 'integer', 'between:1,12'],
            'hijri_day' => ['nullable', 'integer', 'between:1,30'],
            'hijri_month_name' => ['nullable', 'string', 'max:255'],
            'fajr' => ['required', 'date_format:H:i'],
            'sunrise' => ['required', 'date_format:H:i'],
            'dhuhr' => ['required', 'date_format:H:i'],
            'asr' => ['required', 'date_format:H:i'],
            'maghrib' => ['required', 'date_format:H:i'],
            'isha' => ['required', 'date_format:H:i'],
            'hijri_label' => ['nullable', 'string', 'max:255'],
            'special_label' => ['nullable', 'string', 'max:255'],
            'jumuah' => ['nullable', 'date_format:H:i'],
            'iqama_fajr' => ['nullable', 'date_format:H:i'],
            'iqama_dhuhr' => ['nullable', 'date_format:H:i'],
            'iqama_asr' => ['nullable', 'date_format:H:i'],
            'iqama_maghrib' => ['nullable', 'date_format:H:i'],
            'iqama_isha' => ['nullable', 'date_format:H:i'],
            'iqama_jumuah' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string'],
        ]));
    }

    protected function sanitizeTimingPayload(array $payload): array
    {
        foreach (['day_label', 'hijri_month_name', 'hijri_label', 'special_label', 'notes'] as $field) {
            if (array_key_exists($field, $payload)) {
                $payload[$field] = trim((string) $payload[$field]) ?: null;
            }
        }

        if (array_key_exists('jumuah', $payload)) {
            $payload['jumuah'] = $this->normalizeTime($payload['jumuah']);
        }

        // Clearing an iqama field puts that day back under the config rule —
        // it must store null, not an empty string, or the column stops being
        // the "has the mosque overridden this?" answer the screens ask.
        foreach (PrayerTiming::IQAMA_PRAYERS as $prayer) {
            $field = 'iqama_'.$prayer;

            if (array_key_exists($field, $payload)) {
                $payload[$field] = $this->normalizeTime($payload[$field]);
            }
        }

        foreach (['hijri_year', 'hijri_month', 'hijri_day'] as $field) {
            if (array_key_exists($field, $payload) && $payload[$field] === '') {
                $payload[$field] = null;
            }
        }

        return $payload;
    }

    protected function normalizeDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        try {
            return Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    protected function normalizeTime(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject((float) $value)->format('H:i');
        }

        try {
            return Carbon::parse((string) $value)->format('H:i');
        } catch (\Throwable) {
            return null;
        }
    }

    protected function normalizeInteger(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (int) round((float) $value) : (int) $value;
    }

    protected function shiftTime(string $time, int $minutes): string
    {
        $base = CarbonImmutable::createFromFormat('H:i', substr($time, 0, 5), config('app.timezone'));

        return $base->addMinutes($minutes)->format('H:i');
    }

    protected function normalizeBoolean(mixed $value): ?bool
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_bool($value)) {
            return $value;
        }

        $normalized = strtolower(trim((string) $value));

        return match ($normalized) {
            '1', 'true', 'yes', 'y', 'manual' => true,
            '0', 'false', 'no', 'n', 'generated' => false,
            default => null,
        };
    }

    /**
     * Whether a fixed iqama lands before the azan it follows. Within twelve
     * hours only, so an Isha congregation at 00:15 after a 23:40 azan reads as
     * after midnight rather than as nearly a day early.
     */
    protected function iqamaPrecedesAzan(string $iqama, ?string $azan): bool
    {
        if (blank($azan)) {
            return true;
        }

        $toMinutes = static function (string $time): int {
            [$hours, $minutes] = array_map('intval', explode(':', substr($time, 0, 5)));

            return $hours * 60 + $minutes;
        };

        $gap = $toMinutes($azan) - $toMinutes($iqama);

        return $gap > 0 && $gap < 720;
    }

    protected function prayerFields(): array
    {
        return ['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha'];
    }

    protected function spreadsheetColumns(): array
    {
        return [
            'date',
            'day_label',
            'hijri_year',
            'hijri_month',
            'hijri_day',
            'hijri_month_name',
            'generated_year',
            'hijri_label',
            'fajr',
            'sunrise',
            'dhuhr',
            'asr',
            'maghrib',
            'isha',
            'special_label',
            'notes',
            'jumuah',
            'is_manual_override',
        ];
    }

    protected function generatorDefaults(int $year): array
    {
        return [
            'year' => old('year', $year),
            'latitude' => old('latitude', (string) config('mosque.latitude')),
            'longitude' => old('longitude', (string) config('mosque.longitude')),
            'timezone' => old('timezone', config('mosque.timezone')),
            'fajr_angle' => old('fajr_angle', (string) config('mosque.fajr_angle')),
            'isha_angle' => old('isha_angle', (string) config('mosque.isha_angle')),
            'asr_method' => old('asr_method', config('mosque.asr_method')),
            'offsets' => [
                'fajr' => old('offsets.fajr', '0'),
                'sunrise' => old('offsets.sunrise', '0'),
                'dhuhr' => old('offsets.dhuhr', '0'),
                'asr' => old('offsets.asr', '0'),
                'maghrib' => old('offsets.maghrib', '0'),
                'isha' => old('offsets.isha', '0'),
            ],
        ];
    }

    protected function monthName(int $month): string
    {
        return CarbonImmutable::create(null, $month, 1)->format('F');
    }

    protected function resolveHijriUpdateRange(string $startDate, string $endDate, string $mode): array
    {
        $start = CarbonImmutable::parse($startDate);
        $end = CarbonImmutable::parse($endDate);

        if ($mode !== 'shift') {
            return [$start->toDateString(), $end->toDateString()];
        }

        return [
            $start->subMonthNoOverflow()->startOfMonth()->toDateString(),
            $end->addMonthNoOverflow()->endOfMonth()->toDateString(),
        ];
    }

    protected function resolveHijriMonthNames(string $mode, ?string $customMonthNames = null): array
    {
        if ($mode !== 'custom') {
            return HijriCalendar::MONTH_NAMES;
        }

        $lines = collect(preg_split('/\r\n|\r|\n|,/', (string) $customMonthNames))
            ->map(fn ($value) => trim((string) $value))
            ->filter()
            ->values();

        if ($lines->count() !== 12) {
            return HijriCalendar::MONTH_NAMES;
        }

        return $lines
            ->values()
            ->mapWithKeys(fn ($value, $index) => [$index + 1 => $value])
            ->all();
    }

    protected function renderHijriLabel(?string $template, PrayerTiming $timing, array $hijri): ?string
    {
        $template = trim((string) $template);

        if ($template === '') {
            return $hijri['label'];
        }

        return strtr($template, [
            '{day}' => (string) $hijri['day'],
            '{month}' => (string) $hijri['month'],
            '{month_name}' => (string) $hijri['month_name'],
            '{year}' => (string) $hijri['year'],
            '{gregorian_date}' => $timing->date->format('Y-m-d'),
        ]);
    }

    protected function syncFridayJumuahFromDhuhr(PrayerTiming $timing, array &$changes, bool $hasExplicitJumuahOverride): void
    {
        if ($hasExplicitJumuahOverride || ! array_key_exists('dhuhr', $changes) || ! $timing->date?->isFriday()) {
            return;
        }

        $currentDhuhr = $this->normalizeTime($timing->dhuhr);
        $currentJumuah = $this->normalizeTime($timing->jumuah);

        if ($currentJumuah === null || $currentJumuah === $currentDhuhr) {
            $changes['jumuah'] = $changes['dhuhr'];
        }
    }

    protected function resolveTimingHijri(?PrayerTiming $timing, CarbonImmutable $fallbackDate): array
    {
        if ($timing && $timing->hijri_year && $timing->hijri_month && $timing->hijri_day) {
            return [
                'year' => (int) $timing->hijri_year,
                'month' => (int) $timing->hijri_month,
                'day' => (int) $timing->hijri_day,
                'month_name' => $timing->hijri_month_name ?: (HijriCalendar::MONTH_NAMES[(int) $timing->hijri_month] ?? null),
                'label' => $timing->hijri_label ?: HijriCalendar::formatLabel(
                    $timing->hijri_day,
                    $timing->hijri_month_name ?: (HijriCalendar::MONTH_NAMES[(int) $timing->hijri_month] ?? null),
                    $timing->hijri_year,
                ),
            ];
        }

        return HijriCalendar::fromGregorian($fallbackDate);
    }
}
