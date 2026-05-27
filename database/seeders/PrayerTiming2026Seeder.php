<?php

namespace Database\Seeders;

use App\Models\PrayerTiming;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PrayerTiming2026Seeder extends Seeder
{
    public function run(): void
    {
        $workbookPath = database_path('seeders/joensuu_prayer_times_2025_2026.xlsx');

        if (! is_file($workbookPath)) {
            return;
        }

        $sheet = IOFactory::load($workbookPath)->getSheetByName('2026');

        if (! $sheet) {
            return;
        }

        $rows = $sheet->toArray(null, true, true, true);
        $headers = collect(array_shift($rows))
            ->mapWithKeys(fn ($value, $column) => [strtolower(trim((string) $value)) => $column]);

        foreach ($rows as $row) {
            $date = $this->normalizeDate($row[$headers['date'] ?? 'A'] ?? null);

            if (! $date || Carbon::parse($date)->year !== 2026) {
                continue;
            }

            if (PrayerTiming::query()->whereDate('date', $date)->exists()) {
                continue;
            }

            $payload = [
                'date' => $date,
                'day_label' => trim((string) ($row[$headers['day_label'] ?? 'B'] ?? '')) ?: null,
                'hijri_year' => $this->normalizeInteger($row[$headers['hijri_year'] ?? 'C'] ?? null),
                'hijri_month' => $this->normalizeInteger($row[$headers['hijri_month'] ?? 'D'] ?? null),
                'hijri_day' => $this->normalizeInteger($row[$headers['hijri_day'] ?? 'E'] ?? null),
                'hijri_month_name' => trim((string) ($row[$headers['hijri_month_name'] ?? 'F'] ?? '')) ?: null,
                'generated_year' => $this->normalizeInteger($row[$headers['generated_year'] ?? 'G'] ?? null) ?: 2026,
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
                'is_manual_override' => $this->normalizeBoolean($row[$headers['is_manual_override'] ?? 'R'] ?? null) ?? false,
            ];

            if (collect($payload)->only($this->prayerFields())->contains(fn ($value) => ! $value)) {
                continue;
            }

            PrayerTiming::query()->create($payload);
        }
    }

    protected function prayerFields(): array
    {
        return ['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha'];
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
            '1', 'true', 'yes', 'y' => true,
            '0', 'false', 'no', 'n' => false,
            default => null,
        };
    }
}
