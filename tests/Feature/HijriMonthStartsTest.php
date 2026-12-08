<?php

namespace Tests\Feature;

use App\Models\HijriMonthStart;
use App\Models\PrayerPosterTemplate;
use App\Models\PrayerTiming;
use App\Models\User;
use App\Support\HijriMonths;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HijriMonthStartsTest extends TestCase
{
    use RefreshDatabase;

    protected function day(string $date): PrayerTiming
    {
        return PrayerTiming::create([
            'date' => $date,
            'fajr' => '07:30:00', 'sunrise' => '08:55:00', 'dhuhr' => '11:51:00',
            'asr' => '13:06:00', 'maghrib' => '14:43:00', 'isha' => '16:13:00',
            'hijri_day' => 21, 'hijri_month' => 6, 'hijri_year' => 1448,
            'hijri_label' => '18 Jumada-al-Akhir 1448',
        ]);
    }

    protected function hijri(string $date): string
    {
        $h = (new HijriMonths)->resolve(CarbonImmutable::parse($date));

        return $h['day'].' '.$h['month_name'].' '.$h['year'];
    }

    public function test_the_2026_starts_reproduce_the_published_sheets(): void
    {
        // October, November and December 2026 published sheets.
        $this->assertSame('20 Rabi al-Thani 1448', $this->hijri('2026-10-01'));
        $this->assertSame('30 Rabi al-Thani 1448', $this->hijri('2026-10-11'));
        $this->assertSame('1 Jumada al-Ula 1448', $this->hijri('2026-10-12'));
        $this->assertSame('21 Jumada al-Ula 1448', $this->hijri('2026-11-01'));
        $this->assertSame('30 Jumada al-Ula 1448', $this->hijri('2026-11-10'));
        $this->assertSame('1 Jumada al-Akhirah 1448', $this->hijri('2026-11-11'));
        $this->assertSame('21 Jumada al-Akhirah 1448', $this->hijri('2026-12-01'));
        $this->assertSame('29 Jumada al-Akhirah 1448', $this->hijri('2026-12-09'));
        $this->assertSame('1 Rajab 1448', $this->hijri('2026-12-10'));
        $this->assertSame('22 Rajab 1448', $this->hijri('2026-12-31'));
    }

    public function test_a_year_lists_every_month_running_in_it(): void
    {
        $months = (new HijriMonths)->monthsForGregorianYear(2026);

        $this->assertSame('Rajab 1447', $months[0]['name'].' '.$months[0]['year']);
        $this->assertSame('Rajab 1448', end($months)['name'].' '.end($months)['year']);
        $this->assertTrue(end($months)['saved']);
        $this->assertFalse($months[1]['saved']); // Shaaban 1447 is only estimated
    }

    public function test_saving_next_years_starts_rewrites_the_timetable(): void
    {
        $a = $this->day('2027-01-08');
        $b = $this->day('2027-01-09');

        $admin = User::factory()->create(['is_admin' => true]);

        // Rajab 1448 began 2026-12-10 (seeded); say Shaaban was announced for 9 January.
        $this->actingAs($admin)
            ->put(route('admin.hijri-months.update'), [
                'year' => 2027,
                'months' => [
                    ['hijri_year' => 1448, 'hijri_month' => 7, 'starts_on' => '2026-12-10'],
                    ['hijri_year' => 1448, 'hijri_month' => 8, 'starts_on' => '2027-01-09'],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame([30, 7, null], [$a->fresh()->hijri_day, $a->fresh()->hijri_month, $a->fresh()->hijri_label]);
        $this->assertSame([1, 8, 'Shaaban'], [$b->fresh()->hijri_day, $b->fresh()->hijri_month, $b->fresh()->hijri_month_name]);
    }

    public function test_a_month_that_is_not_29_or_30_days_is_refused(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('admin.hijri-months.update'), [
                'year' => 2027,
                'months' => [
                    ['hijri_year' => 1448, 'hijri_month' => 7, 'starts_on' => '2026-12-10'],
                    ['hijri_year' => 1448, 'hijri_month' => 8, 'starts_on' => '2027-01-11'],
                ],
            ])
            ->assertSessionHasErrors('months');

        $this->assertSame(0, HijriMonthStart::query()->where('hijri_month', 8)->count());
    }

    public function test_the_page_loads_for_admins(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.hijri-months.index', ['year' => 2026]))
            ->assertOk()
            ->assertSee('Rajab 1448')
            ->assertSee('2026-12-10');
    }

    public function test_copying_a_poster_writes_the_month_change_line(): void
    {
        $november = new PrayerPosterTemplate([
            'name' => 'November Prayer Time', 'title' => 'Prayer Times',
            'subtitle' => 'Jumada al-Ula ends 11.10 – Jumada al-Akhirah begins 11.11',
            'start_date' => '2026-11-01', 'end_date' => '2026-11-30',
            'header_background_color' => '#67c587', 'header_text_color' => '#111827',
            'body_text_color' => '#111827', 'accent_text_color' => '#d92222', 'border_color' => '#6b7280',
        ]);

        $this->assertSame('Jumada al-Akhirah ends 12.09 – Rajab begins 12.10', $november->copyForNextPeriod()->subtitle);
    }
}
