<?php

namespace Tests\Feature;

use App\Models\PrayerTiming;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class FridayJumuahDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_jumuah_instead_of_dhuhr_on_friday(): void
    {
        $this->withoutVite();

        Carbon::setTestNow('2026-03-27 10:00:00');

        PrayerTiming::query()->create([
            'date' => '2026-03-27',
            'fajr' => '05:10',
            'sunrise' => '06:45',
            'dhuhr' => '12:28',
            'asr' => '15:40',
            'maghrib' => '18:12',
            'isha' => '19:45',
            'jumuah' => '13:15',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Jumuah');
        $response->assertDontSee('Dhuhr');
        $response->assertSee('13:15');
    }

    public function test_live_prayer_page_shows_jumuah_instead_of_dhuhr_on_friday(): void
    {
        $this->withoutVite();

        Carbon::setTestNow('2026-03-27 10:00:00');

        PrayerTiming::query()->create([
            'date' => '2026-03-27',
            'fajr' => '05:10',
            'sunrise' => '06:45',
            'dhuhr' => '12:28',
            'asr' => '15:40',
            'maghrib' => '18:12',
            'isha' => '19:45',
            'jumuah' => '13:15',
        ]);

        $response = $this->get(route('prayer.live'));

        $response->assertOk();
        $response->assertSee('Jumuah');
        $response->assertDontSee('Dhuhr');
        $response->assertSee('13:15');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }
}
