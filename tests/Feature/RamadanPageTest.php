<?php

namespace Tests\Feature;

use App\Models\HijriMonthStart;
use App\Models\PrayerPosterTemplate;
use App\Models\PrayerTiming;
use App\Support\PrayerPosterBuilder;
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

    public function test_the_poster_offers_suhoor_and_iftar_or_every_prayer(): void
    {
        Carbon::setTestNow('2026-12-08 12:00:00');
        $this->timing('2027-02-08', '06:47:00', '16:19:00');
        $this->timing('2027-02-09', '06:44:00', '16:22:00');
        $this->timing('2027-03-09', '05:14:00', '17:44:00');
        PrayerPosterTemplate::create(PrayerPosterBuilder::blankTemplate()->only([
            'header_background_color', 'header_text_color', 'body_text_color', 'accent_text_color',
            'border_color', 'text_colors', 'display_options', 'columns',
        ]) + [
            'name' => 'December', 'title' => 'Prayer Times', 'location_text' => 'Joensuu - Karelia',
            'start_date' => '2026-12-01', 'end_date' => '2026-12-31', 'is_published' => true,
        ]);

        $this->get(route('ramadan'))->assertOk()->assertSee('ramadan/poster.svg', false);

        $fasting = $this->get(route('ramadan.poster'))->assertOk();
        $this->assertStringStartsWith('image/svg+xml', $fasting->headers->get('Content-Type'));
        $fasting->assertSee('Ramadan 1448 · Timetable')
            // Styled by the mosque's own published poster.
            ->assertSee('Joensuu - Karelia')
            ->assertSee('08.02.2027 – 09.03.2027 · Eid al-Fitr 10.03.2027 (expected)')
            ->assertSee('Suhoor ends (Fajr)')
            ->assertSee('06:47')
            ->assertSee('16:22')
            ->assertSee('1 · Mon - 08 Feb')
            ->assertSee('2 · Tue - 09 Feb')
            // The last day of Ramadan is on it too: day 30, the day before Eid.
            ->assertSee('30 · Tue - 09 Mar')
            ->assertDontSee('data-column-header="isha"', false)
            ->assertDontSee('data-column-header="dhuhr"', false);

        $this->get(route('ramadan.poster', ['prayers' => 'all']))
            ->assertOk()
            ->assertSee('Fajr / Suhoor')
            ->assertSee('Maghrib / Iftar')
            ->assertSee('data-column-header="isha"', false)
            ->assertSee('data-column-header="dhuhr"', false)
            ->assertSee('18:40');
    }

    public function test_without_times_there_is_no_poster_to_download(): void
    {
        Carbon::setTestNow('2026-12-08 12:00:00');

        $this->get(route('ramadan'))->assertOk()->assertDontSee('ramadan/poster.svg', false);
        $this->get(route('ramadan.poster'))->assertNotFound();
    }

    public function test_the_homepage_banner_shows_only_in_shaban_and_ramadan(): void
    {
        Carbon::setTestNow('2026-12-08 12:00:00');
        $this->get(route('home'))->assertOk()->assertDontSee(route('ramadan').'" class="hx-rmd-banner"', false);

        Carbon::setTestNow('2027-01-20 12:00:00');
        $this->get(route('home'))->assertOk()->assertSee('class="hx-rmd-banner"', false);
    }
}
