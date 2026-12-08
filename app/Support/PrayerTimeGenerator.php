<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class PrayerTimeGenerator
{
    public function generateDay(CarbonImmutable $date, array $settings): array
    {
        $latitude = (float) $settings['latitude'];
        $longitude = (float) $settings['longitude'];
        $timezone = (string) $settings['timezone'];
        $fajrAngle = (float) $settings['fajr_angle'];
        $ishaAngle = (float) $settings['isha_angle'];
        $asrFactor = ($settings['asr_method'] ?? 'standard') === 'hanafi' ? 2 : 1;
        $offsets = $settings['offsets'] ?? [];

        $dayOfYear = (int) $date->dayOfYear;
        $daysInYear = $date->isLeapYear() ? 366 : 365;
        $gamma = (2 * M_PI / $daysInYear) * ($dayOfYear - 1);

        $equationOfTime = 229.18 * (
            0.000075
            + 0.001868 * cos($gamma)
            - 0.032077 * sin($gamma)
            - 0.014615 * cos(2 * $gamma)
            - 0.040849 * sin(2 * $gamma)
        );

        $declination = 0.006918
            - 0.399912 * cos($gamma)
            + 0.070257 * sin($gamma)
            - 0.006758 * cos(2 * $gamma)
            + 0.000907 * sin(2 * $gamma)
            - 0.002697 * cos(3 * $gamma)
            + 0.00148 * sin(3 * $gamma);

        // The offset at local noon: clocks change at 03:00/04:00, so midnight
        // would put the whole changeover day an hour out.
        $timezoneOffsetMinutes = CarbonImmutable::parse($date->toDateString().' 12:00', $timezone)->offset / 60;
        $solarNoon = 720 - (4 * $longitude) - $equationOfTime + $timezoneOffsetMinutes;

        $sunriseAngle = $this->hourAngle($latitude, $declination, -0.833);
        $fajrAngleDegrees = $this->hourAngle($latitude, $declination, -$fajrAngle);
        $ishaAngleDegrees = $this->hourAngle($latitude, $declination, -$ishaAngle);
        $asrAngle = rad2deg(atan(1 / ($asrFactor + tan(abs(deg2rad($latitude) - $declination)))));
        $asrHourAngle = $this->hourAngle($latitude, $declination, $asrAngle);

        $sunrise = $sunriseAngle === null ? 360 : $solarNoon - (4 * $sunriseAngle);
        $sunset = $sunriseAngle === null ? 1080 : $solarNoon + (4 * $sunriseAngle);
        $nightLength = (1440 - $sunset) + $sunrise;

        $fajr = $fajrAngleDegrees === null
            ? $sunrise - ($nightLength * ($fajrAngle / 60))
            : $solarNoon - (4 * $fajrAngleDegrees);
        $isha = $ishaAngleDegrees === null
            ? $sunset + ($nightLength * ($ishaAngle / 60))
            : $solarNoon + (4 * $ishaAngleDegrees);

        $times = [
            'fajr' => $this->applyOffset($fajr, (int) ($offsets['fajr'] ?? 0)),
            'sunrise' => $this->applyOffset($sunrise, (int) ($offsets['sunrise'] ?? 0)),
            'dhuhr' => $this->applyOffset($solarNoon, (int) ($offsets['dhuhr'] ?? 0)),
            'asr' => $this->applyOffset($asrHourAngle === null ? $solarNoon + 240 : $solarNoon + (4 * $asrHourAngle), (int) ($offsets['asr'] ?? 0)),
            'maghrib' => $this->applyOffset($sunset, (int) ($offsets['maghrib'] ?? 0)),
            'isha' => $this->applyOffset($isha, (int) ($offsets['isha'] ?? 0)),
        ];

        return array_map(fn (float $minutes) => $this->formatMinutes($minutes), $times);
    }

    protected function hourAngle(float $latitude, float $declinationRadians, float $solarAltitudeDegrees): ?float
    {
        $latRad = deg2rad($latitude);
        $altitudeRad = deg2rad($solarAltitudeDegrees);

        $cosH = (sin($altitudeRad) - sin($latRad) * sin($declinationRadians))
            / (cos($latRad) * cos($declinationRadians));

        if ($cosH < -1 || $cosH > 1) {
            return null;
        }

        return rad2deg(acos($cosH));
    }

    protected function applyOffset(float $minutes, int $offset): float
    {
        return $minutes + $offset;
    }

    protected function formatMinutes(float $minutes): string
    {
        $rounded = (int) round($minutes);
        $normalized = (($rounded % 1440) + 1440) % 1440;
        $hours = intdiv($normalized, 60);
        $mins = $normalized % 60;

        return sprintf('%02d:%02d', $hours, $mins);
    }
}
