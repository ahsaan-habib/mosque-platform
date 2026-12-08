<?php

namespace Tests\Unit;

use App\Support\PrayerTimeGenerator;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class PrayerTimeGeneratorTest extends TestCase
{
    public function test_it_generates_all_prayer_times_for_a_high_latitude_city(): void
    {
        $generator = new PrayerTimeGenerator();

        $times = $generator->generateDay(CarbonImmutable::parse('2026-03-28'), [
            'latitude' => 62.6010,
            'longitude' => 29.7636,
            'timezone' => 'Europe/Helsinki',
            'fajr_angle' => 15,
            'isha_angle' => 15,
            'asr_method' => 'standard',
            'offsets' => [],
        ]);

        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $times['fajr']);
        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $times['isha']);
        $this->assertLessThan($this->minutes($times['sunrise']), $this->minutes($times['fajr']));
        $this->assertLessThan($this->minutes($times['dhuhr']), $this->minutes($times['sunrise']));
        $this->assertLessThan($this->minutes($times['asr']), $this->minutes($times['dhuhr']));
        $this->assertLessThan($this->minutes($times['maghrib']), $this->minutes($times['asr']));
        $this->assertLessThan($this->minutes($times['isha']), $this->minutes($times['maghrib']));
    }

    public function test_it_handles_high_latitude_summer_dates_without_missing_times(): void
    {
        $generator = new PrayerTimeGenerator();

        $times = $generator->generateDay(CarbonImmutable::parse('2026-06-21'), [
            'latitude' => 62.6010,
            'longitude' => 29.7636,
            'timezone' => 'Europe/Helsinki',
            'fajr_angle' => 15,
            'isha_angle' => 15,
            'asr_method' => 'standard',
            'offsets' => [],
        ]);

        foreach ($times as $time) {
            $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $time);
        }
    }

    protected function minutes(string $time): int
    {
        [$hours, $minutes] = array_map('intval', explode(':', $time));

        return ($hours * 60) + $minutes;
    }
}
