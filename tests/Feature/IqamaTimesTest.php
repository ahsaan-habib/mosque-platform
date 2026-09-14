<?php

namespace Tests\Feature;

use App\Models\PrayerTiming;
use App\Models\User;
use App\Support\PrayerSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IqamaTimesTest extends TestCase
{
    use RefreshDatabase;

    protected function timing(array $attributes = []): PrayerTiming
    {
        return PrayerTiming::create(array_merge([
            'date'    => '2026-04-09',   // a Thursday, so no Jumuah in the way
            'fajr'    => '04:01:00',
            'sunrise' => '05:26:00',
            'dhuhr'   => '13:03:00',
            'asr'     => '16:57:00',
            'maghrib' => '20:39:00',
            'isha'    => '22:09:00',
        ], $attributes));
    }

    public function test_the_default_iqama_is_the_configured_offset_after_the_azan(): void
    {
        $timing = $this->timing();

        // Fajr +20, Dhuhr +10, Asr +10, Maghrib +5, Isha +15.
        $this->assertSame('04:21', $timing->iqamaFor('fajr'));
        $this->assertSame('13:13', $timing->iqamaFor('dhuhr'));
        $this->assertSame('17:07', $timing->iqamaFor('asr'));
        $this->assertSame('20:44', $timing->iqamaFor('maghrib'));
        $this->assertSame('22:24', $timing->iqamaFor('isha'));
    }

    public function test_a_mosque_can_override_any_single_prayer_on_any_single_day(): void
    {
        $timing = $this->timing(['iqama_fajr' => '05:00:00']);

        $this->assertSame('05:00', $timing->iqamaFor('fajr'));
        $this->assertTrue($timing->hasExplicitIqamaFor('fajr'));

        // The others keep following the rule.
        $this->assertSame('13:13', $timing->iqamaFor('dhuhr'));
        $this->assertFalse($timing->hasExplicitIqamaFor('dhuhr'));
    }

    public function test_an_untouched_day_follows_a_later_change_to_the_offsets(): void
    {
        $timing = $this->timing();
        $this->assertSame('04:21', $timing->iqamaFor('fajr'));

        config(['mosque.iqama.fajr.offset' => 25]);

        // Nothing was written to the row, so the new rule reaches it. This is
        // why the derived value must never be stored.
        $this->assertSame('04:26', $timing->fresh()->iqamaFor('fajr'));
    }

    public function test_an_overridden_day_ignores_a_later_change_to_the_offsets(): void
    {
        $timing = $this->timing(['iqama_maghrib' => '20:50:00']);

        config(['mosque.iqama.maghrib.offset' => 45]);

        $this->assertSame('20:50', $timing->fresh()->iqamaFor('maghrib'));
    }

    public function test_optional_rounding_pushes_up_to_the_next_boundary(): void
    {
        config(['mosque.iqama.fajr.round' => 15]);

        // 04:01 + 20 = 04:21, rounded up to the quarter hour.
        $this->assertSame('04:30', $this->timing()->iqamaFor('fajr'));
    }

    public function test_rounding_leaves_a_time_already_on_the_boundary_alone(): void
    {
        config(['mosque.iqama.dhuhr.round' => 15, 'mosque.iqama.dhuhr.offset' => 30]);

        // 13:00 + 30 = 13:30, which is already a quarter-hour boundary and
        // must not be pushed on to 13:45.
        $this->assertSame('13:30', $this->timing(['dhuhr' => '13:00:00'])->iqamaFor('dhuhr'));
    }

    public function test_sunrise_never_has_a_congregation(): void
    {
        $this->assertNull($this->timing()->iqamaFor('sunrise'));
        $this->assertNull(PrayerTiming::deriveIqama('05:26:00', 'sunrise'));
    }

    public function test_a_congregation_late_at_night_wraps_rather_than_overflowing(): void
    {
        config(['mosque.iqama.isha.offset' => 60]);

        $this->assertSame('00:30', $this->timing(['isha' => '23:30:00'])->iqamaFor('isha'));
    }

    public function test_the_schedule_rows_carry_the_iqama_and_whether_it_is_a_default(): void
    {
        $rows = PrayerSchedule::rows($this->timing(['iqama_asr' => '17:30:00']))->keyBy('key');

        $this->assertSame('04:21', $rows['fajr']['iqama']);
        $this->assertTrue($rows['fajr']['iqama_is_default']);

        $this->assertSame('17:30', $rows['asr']['iqama']);
        $this->assertFalse($rows['asr']['iqama_is_default']);

        $this->assertNull($rows['sunrise']['iqama']);
    }

    public function test_a_friday_row_reads_the_jumuah_columns(): void
    {
        // 2026-04-10 is a Friday.
        $timing = $this->timing([
            'date'         => '2026-04-10',
            'jumuah'       => '13:30:00',
            'iqama_jumuah' => '13:45:00',
        ]);

        $rows = PrayerSchedule::rows($timing)->keyBy('key');

        $this->assertSame('13:30:00', $rows['dhuhr']['time']);
        $this->assertSame('13:45', $rows['dhuhr']['iqama']);
        $this->assertSame(__('ui.prayer.jumuah'), $rows['dhuhr']['name']);
    }

    public function test_an_admin_can_save_an_iqama_override_and_clear_it_again(): void
    {
        $timing = $this->timing();
        $admin = User::factory()->create(['is_admin' => true]);

        $row = [
            'fajr' => '04:01', 'sunrise' => '05:26', 'dhuhr' => '13:03',
            'asr' => '16:57', 'maghrib' => '20:39', 'isha' => '22:09',
        ];

        $this->actingAs($admin)->put(route('admin.prayer-timings.month-update'), [
            'year' => 2026, 'month' => 4,
            'rows' => [$timing->id => $row + ['iqama_fajr' => '05:15']],
        ])->assertRedirect();

        $this->assertSame('05:15', $timing->fresh()->iqamaFor('fajr'));

        // Clearing the field puts the day back under the rule rather than
        // storing an empty string that would read as "no congregation".
        $this->actingAs($admin)->put(route('admin.prayer-timings.month-update'), [
            'year' => 2026, 'month' => 4,
            'rows' => [$timing->id => $row + ['iqama_fajr' => '']],
        ])->assertRedirect();

        $fresh = $timing->fresh();
        $this->assertNull($fresh->iqama_fajr);
        $this->assertFalse($fresh->hasExplicitIqamaFor('fajr'));
        $this->assertSame('04:21', $fresh->iqamaFor('fajr'));
    }

    public function test_a_fixed_isha_can_be_set_across_a_season_and_reset_again(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $december = $this->timing(['date' => '2026-12-10', 'isha' => '17:40:00']);
        $january = $this->timing(['date' => '2027-01-10', 'isha' => '18:05:00']);
        // Late March: Isha is already after 18:15, so a fixed 18:15 would be a
        // congregation before its own azan.
        $march = $this->timing(['date' => '2027-03-25', 'isha' => '20:10:00']);

        $this->actingAs($admin)->post(route('admin.prayer-timings.bulk-update'), [
            'start_date' => '2026-11-01',
            'end_date' => '2027-03-31',
            'update_mode' => 'shift',
            'iqama_set' => ['isha' => '18:15'],
        ])->assertRedirect()->assertSessionHas('status', fn ($status) => str_contains($status, '1 iqama time(s) were not set'));

        $this->assertSame('18:15', $december->fresh()->iqamaFor('isha'));
        $this->assertSame('18:15', $january->fresh()->iqamaFor('isha'));
        $this->assertSame('20:25', $march->fresh()->iqamaFor('isha'));
        $this->assertFalse($march->fresh()->hasExplicitIqamaFor('isha'));

        // Setting a congregation time is not an edit to the azan.
        $this->assertFalse((bool) $december->fresh()->is_manual_override);

        // The other prayers keep following their offsets.
        $this->assertSame('13:13', $december->fresh()->iqamaFor('dhuhr'));

        $this->actingAs($admin)->post(route('admin.prayer-timings.bulk-update'), [
            'start_date' => '2026-11-01',
            'end_date' => '2027-03-31',
            'update_mode' => 'shift',
            'iqama_clear' => ['isha' => '1'],
        ])->assertRedirect();

        $this->assertNull($december->fresh()->iqama_isha);
        $this->assertSame('17:55', $december->fresh()->iqamaFor('isha'));
    }
}
