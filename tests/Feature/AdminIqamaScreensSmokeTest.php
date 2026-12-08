<?php

namespace Tests\Feature;

use App\Models\PrayerTiming;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminIqamaScreensSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_timing_form_offers_an_iqama_field_per_prayer(): void
    {
        $timing = PrayerTiming::create([
            'date' => now()->startOfMonth()->format('Y-m-d'),
            'fajr' => '04:01:00', 'sunrise' => '05:26:00', 'dhuhr' => '13:03:00',
            'asr' => '16:57:00', 'maghrib' => '20:39:00', 'isha' => '22:09:00',
        ]);

        $admin = User::factory()->create(['is_admin' => true]);

        // The month index is not asserted here: it groups with MySQL's year(),
        // which the sqlite test database has no function for. It is covered by
        // the browser check instead.

        $this->actingAs($admin)
            ->get(route('admin.prayer-timings.edit', $timing))
            ->assertOk()
            ->assertSee('Congregation times')
            ->assertSee('iqama_maghrib')
            ->assertSee('Default: 20:44');
    }
}
