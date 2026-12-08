<?php

namespace Tests\Feature;

use App\Models\HijriMonthStart;
use App\Models\PrayerTiming;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RamadanPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['mosque.timezone' => 'Europe/Helsinki']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    protected function timing(string $date, string $fajr = '06:06:00', string $maghrib = '16:51:00'): PrayerTiming
    {
        return PrayerTiming::create([
            'date' => $date, 'fajr' => $fajr, 'sunrise' => '08:10:00', 'dhuhr' => '12:20:00',
            'asr' => '14:30:00', 'maghrib' => $maghrib, 'isha' => '18:40:00',
        ]);
    }

    public function test_before_ramadan_it_counts_down_to_the_expected_start(): void
    {
        Carbon::setTestNow('2026-12-08 12:00:00');

        $this->get(route('ramadan'))
            ->assertOk()
            ->assertSee('Ramadan is coming')
            ->assertSee('Expected')
            ->assertSee('Monday 8 February 2027')
            ->assertSee('62')
            // No timetable published for February yet: say so instead of inventing times.
            ->assertSee('Times appear here once the mosque publishes the timetable');
    }

    public function test_a_saved_start_is_shown_as_confirmed_and_moves_the_dates(): void
    {
        Carbon::setTestNow('2026-12-08 12:00:00');
        HijriMonthStart::create(['hijri_year' => 1448, 'hijri_month' => 9, 'starts_on' => '2027-02-09']);

        $this->get(route('ramadan'))
            ->assertOk()
            ->assertSee('Confirmed')
            ->assertSee('Tuesday 9 February 2027');
    }

    public function test_during_ramadan_it_shows_the_day_and_todays_times(): void
    {
        Carbon::setTestNow('2027-02-10 12:00:00');
        $this->timing('2027-02-10', '06:02:00', '16:57:00');

        $this->get(route('ramadan'))
            ->assertOk()
            ->assertSee('Ramadan Mubarak')
            ->assertSee('Day 3 of 30')
            ->assertSee('06:02')
            ->assertSee('16:57')
            ->assertSee('10 h 55 min')
            ->assertSee('data-iftar-at="2027-02-10T16:57:00+02:00"', false);
    }

    public function test_the_homepage_banner_shows_only_in_shaban_and_ramadan(): void
    {
        Carbon::setTestNow('2026-12-08 12:00:00');
        $this->get(route('home'))->assertOk()->assertDontSee(route('ramadan').'" class="hx-rmd-banner"', false);

        Carbon::setTestNow('2027-01-20 12:00:00');
        $this->get(route('home'))->assertOk()->assertSee('class="hx-rmd-banner"', false);
    }
}
