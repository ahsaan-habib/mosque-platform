<?php

namespace Database\Seeders;

use App\Models\PrayerTiming;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * PrayerTimingSeeder
 *
 * Imports prayer-time data from an Excel workbook placed at:
 *   database/seeders/prayer_times.xlsx
 *
 * Expected workbook format
 * ─────────────────────────
 * • One sheet per year, named with the 4-digit year (e.g. "2025", "2026").
 * • First row = column headers (case-insensitive, trimmed):
 *     date, day_label, hijri_year, hijri_month, hijri_day,
 *     hijri_month_name, hijri_label, fajr, sunrise, dhuhr,
 *     asr, maghrib, isha, jumuah, special_label, notes, is_manual_override
 * • All six core prayer columns (fajr, sunrise, dhuhr, asr, maghrib, isha)
 *   must be present for a row to be imported.
 *
 * Getting a template
 * ──────────────────
 * Download the template from the admin panel:
 *   Admin → Prayer Timings → Download Template
 *
 * Safety
 * ──────
 * • Only inserts rows for dates that do not already exist in prayer_timings.
 * • Rows with incomplete core prayer times are skipped.
 * • Running this seeder multiple times is safe (idempotent).
 *
 * Specifying which years to seed
 * ───────────────────────────────
 * By default, all sheets whose name is a 4-digit year are imported.
 * Set PRAYER_SEED_YEAR=2026 in .env to import only that year.
 */
class PrayerTimingSeeder extends Seeder
{
    public function run(): void
    {
        $workbookPath = database_path('seeders/prayer_times.xlsx');

        if (! is_file($workbookPath)) {
            $this->command?->info('PrayerTimingSeeder: prayer_times.xlsx not found — skipping prayer time import.');
            $this->command?->info('Place your Excel workbook at database/seeders/prayer_times.xlsx to seed prayer times.');
            return;
        }

        $spreadsheet = IOFactory::load($workbookPath);
        $targetYear  = env('PRAYER_SEED_YEAR');

        foreach ($spreadsheet->getSheetNames() as $sheetName) {
            // Only process sheets named as 4-digit years
            if (! preg_match('/^\d{4}$/', $sheetName)) {
                continue;
            }

            if ($targetYear && (string) $targetYear !== $sheetName) {
                continue;
            }

            $year  = (int) $sheetName;
            $sheet = $spreadsheet->getSheetByName($sheetName);

            if (! $sheet) {
                continue;
            }

            $imported = 0;
            $skipped  = 0;

            $rows    = $sheet->toArray(null, true, true, true);
            $headers = collect(array_shift($rows))
                ->mapWithKeys(fn ($value, $column) => [strtolower(trim((string) $value)) => $column]);

            foreach ($rows as $row) {
                $date = $this->normalizeDate($row[$headers['date'] ?? 'A'] ?? null);

                if (! $date || Carbon::parse($date)->year !== $year) {
                    continue;
                }

                if (PrayerTiming::query()->whereDate('date', $date)->exists()) {
                    $skipped++;
                    continue;
                }

                $payload = [
                    'date'              => $date,
                    'day_label'         => $this->normalizeString($row[$headers['day_label'] ?? 'B'] ?? null),
                    'hijri_year'        => $this->normalizeInteger($row[$headers['hijri_year'] ?? 'C'] ?? null),
                    'hijri_month'       => $this->normalizeInteger($row[$headers['hijri_month'] ?? 'D'] ?? null),
                    'hijri_day'         => $this->normalizeInteger($row[$headers['hijri_day'] ?? 'E'] ?? null),
                    'hijri_month_name'  => $this->normalizeString($row[$headers['hijri_month_name'] ?? 'F'] ?? null),
                    'generated_year'    => $this->normalizeInteger($row[$headers['generated_year'] ?? 'G'] ?? null) ?: $year,
                    'hijri_label'       => $this->normalizeString($row[$headers['hijri_label'] ?? 'H'] ?? null),
                    'fajr'              => $this->normalizeTime($row[$headers['fajr'] ?? 'I'] ?? null),
                    'sunrise'           => $this->normalizeTime($row[$headers['sunrise'] ?? 'J'] ?? null),
                    'dhuhr'             => $this->normalizeTime($row[$headers['dhuhr'] ?? 'K'] ?? null),
                    'asr'               => $this->normalizeTime($row[$headers['asr'] ?? 'L'] ?? null),
                    'maghrib'           => $this->normalizeTime($row[$headers['maghrib'] ?? 'M'] ?? null),
                    'isha'              => $this->normalizeTime($row[$headers['isha'] ?? 'N'] ?? null),
                    'special_label'     => $this->normalizeString($row[$headers['special_label'] ?? 'O'] ?? null),
                    'notes'             => $this->normalizeString($row[$headers['notes'] ?? 'P'] ?? null),
                    'jumuah'            => $this->normalizeTime($row[$headers['jumuah'] ?? 'Q'] ?? null),
                    'is_manual_override' => $this->normalizeBoolean($row[$headers['is_manual_override'] ?? 'R'] ?? null) ?? false,
                ];

                // Skip rows missing any of the six core prayer times
                $coreTimes = collect($payload)->only(['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha']);
                if ($coreTimes->contains(fn ($value) => ! $value)) {
                    continue;
                }

                PrayerTiming::query()->create($payload);
                $imported++;
            }

            $this->command?->info("PrayerTimingSeeder: {$sheetName} — {$imported} rows imported, {$skipped} already existed.");
        }
    }

    // ── Normalizers ───────────────────────────────────────────────────────────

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

    protected function normalizeString(mixed $value): ?string
    {
        $trimmed = trim((string) ($value ?? ''));

        return $trimmed !== '' ? $trimmed : null;
    }

    protected function normalizeBoolean(mixed $value): ?bool
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_bool($value)) {
            return $value;
        }

        return match (strtolower(trim((string) $value))) {
            '1', 'true', 'yes', 'y' => true,
            '0', 'false', 'no', 'n' => false,
            default                  => null,
        };
    }
}
