<?php

namespace Tests\Feature;

use App\Models\HijriMonthStart;
use App\Models\PrayerPosterTemplate;
use App\Models\User;
use App\Support\PrayerPosterBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrayerPosterCopyTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    protected function template(array $attributes = []): PrayerPosterTemplate
    {
        return PrayerPosterTemplate::create(array_merge([
            'name' => 'Masjid Timetable — Mar 2026',
            'title' => 'Prayer Timetable',
            'subtitle' => 'Ramadan 1447',
            'location_text' => 'City — Region',
            'date_text' => '2026. 03. 01',
            'footer_text' => 'Please arrive five minutes early.',
            'start_date' => '2026-03-01',
            'end_date' => '2026-03-31',
            'header_background_color' => '#123456',
            'header_text_color' => '#ffffff',
            'body_text_color' => '#222222',
            'accent_text_color' => '#ff0000',
            'border_color' => '#cccccc',
            'is_published' => true,
            'text_colors' => [
                'title' => '#101010',
                'subtitle' => '#202020',
                'location_text' => '#303030',
                'date_text' => '#404040',
                'footer_text' => '#505050',
            ],
            'display_options' => array_merge(PrayerPosterBuilder::defaultDisplayOptions(), [
                'day_label_layout' => 'hijri_miladi_compact',
                'day_label_month_primary' => 'Ramadan',
                'day_label_month_secondary' => 'March',
                'day_label_weekday_language' => 'finnish',
                'day_label_friday_color' => '#abcdef',
            ]),
            'columns' => PrayerPosterBuilder::normalizedColumns([
                ['key' => 'day_label', 'label' => 'Hijri-Miladi', 'order' => 1, 'enabled' => true, 'accent' => false],
                ['key' => 'fajr', 'label' => 'Sahur ends', 'order' => 2, 'enabled' => true, 'accent' => true],
            ]),
        ], $attributes));
    }

    public function test_a_copy_carries_the_labels_and_the_theme_choices(): void
    {
        // With no saved Hijri month start in the new month the subtitle is
        // copied as written (HijriMonthStartsTest covers the generated line).
        HijriMonthStart::query()->delete();

        $copy = $this->template()->copyForNextPeriod();

        $this->assertSame('Prayer Timetable', $copy->title);
        $this->assertSame('Ramadan 1447', $copy->subtitle);
        $this->assertSame('City — Region', $copy->location_text);
        $this->assertSame('Please arrive five minutes early.', $copy->footer_text);

        $this->assertSame('#123456', $copy->header_background_color);
        $this->assertSame('#ffffff', $copy->header_text_color);
        $this->assertSame('#ff0000', $copy->accent_text_color);
        $this->assertSame('#101010', $copy->text_colors['title']);
        $this->assertSame('#505050', $copy->text_colors['footer_text']);

        $this->assertSame('hijri_miladi_compact', $copy->display_options['day_label_layout']);
        $this->assertSame('finnish', $copy->display_options['day_label_weekday_language']);
        $this->assertSame('#abcdef', $copy->display_options['day_label_friday_color']);

        $labels = collect($copy->columns)->pluck('label', 'key');
        $this->assertSame('Hijri-Miladi', $labels['day_label']);
        $this->assertSame('Sahur ends', $labels['fajr']);
    }

    public function test_a_copy_carries_no_dates(): void
    {
        $copy = $this->template()->copyForNextPeriod();

        // The one field that is a printed date rather than a label.
        $this->assertNull($copy->date_text);

        // March was a whole calendar month, so the copy is April.
        $this->assertSame('2026-04-01', $copy->start_date->format('Y-m-d'));
        $this->assertSame('2026-04-30', $copy->end_date->format('Y-m-d'));

        // A month name is a date wearing a label's clothes.
        $this->assertSame('', $copy->display_options['day_label_month_primary']);
        $this->assertSame('', $copy->display_options['day_label_month_secondary']);
    }

    public function test_a_copy_is_always_a_draft(): void
    {
        $this->assertFalse($this->template(['is_published' => true])->copyForNextPeriod()->is_published);
    }

    public function test_a_partial_range_keeps_its_shape_and_moves_a_month(): void
    {
        $copy = $this->template(['start_date' => '2026-03-12', 'end_date' => '2026-04-10'])->copyForNextPeriod();

        $this->assertSame('2026-04-12', $copy->start_date->format('Y-m-d'));
        $this->assertSame('2026-05-10', $copy->end_date->format('Y-m-d'));
    }

    public function test_the_month_in_the_name_is_replaced_rather_than_stacked(): void
    {
        $first = $this->template()->copyForNextPeriod();
        $this->assertSame('Masjid Timetable — Apr 2026', $first->name);

        $first->save();
        $this->assertSame('Masjid Timetable — May 2026', $first->fresh()->copyForNextPeriod()->name);
    }

    public function test_no_prayer_times_can_travel_with_a_copy(): void
    {
        // A template has no time columns at all: a poster reads them from the
        // timetable for its own range. This holds the invariant so a future
        // column cannot quietly break it.
        $times = ['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha', 'jumuah'];

        foreach (array_merge($times, ['start_date', 'end_date', 'date_text']) as $field) {
            $this->assertNotContains($field, PrayerPosterTemplate::INHERITED_ATTRIBUTES);
        }
    }

    public function test_the_duplicate_button_creates_next_months_draft_and_opens_it(): void
    {
        $source = $this->template();

        $this->actingAs($this->admin())
            ->post(route('admin.prayer-posters.duplicate', $source))
            ->assertRedirect();

        $this->assertSame(2, PrayerPosterTemplate::count());

        $copy = PrayerPosterTemplate::where('id', '!=', $source->id)->first();

        $this->assertSame('Prayer Timetable', $copy->title);
        $this->assertSame('2026-04-01', $copy->start_date->format('Y-m-d'));
        $this->assertFalse($copy->is_published);
        $this->assertSame('#101010', $copy->text_colors['title']);
    }

    public function test_the_create_form_prefills_from_the_chosen_poster(): void
    {
        $source = $this->template();

        $this->actingAs($this->admin())
            ->get(route('admin.prayer-posters.create', ['copy_from' => $source->id]))
            ->assertOk()
            ->assertSee('Masjid Timetable — Apr 2026')
            ->assertSee('Prayer Timetable')
            ->assertSee('Sahur ends')
            ->assertSee('2026-04-01');
    }

    public function test_saving_a_copied_form_keeps_the_options_the_form_has_no_fields_for(): void
    {
        $source = $this->template();
        $copy = $source->copyForNextPeriod();

        $columns = [];
        foreach ($copy->columns as $column) {
            $columns[$column['key']] = [
                'key' => $column['key'],
                'label' => $column['label'],
                'order' => $column['order'],
                'enabled' => $column['enabled'] ? '1' : '0',
                'accent' => $column['accent'] ? '1' : '0',
            ];
        }

        $this->actingAs($this->admin())
            ->post(route('admin.prayer-posters.store'), [
                'copy_from' => $source->id,
                'name' => $copy->name,
                'title' => $copy->title,
                'subtitle' => $copy->subtitle,
                'location_text' => $copy->location_text,
                'footer_text' => $copy->footer_text,
                'start_date' => $copy->start_date->format('Y-m-d'),
                'end_date' => $copy->end_date->format('Y-m-d'),
                'header_background_color' => $copy->header_background_color,
                'header_text_color' => $copy->header_text_color,
                'body_text_color' => $copy->body_text_color,
                'accent_text_color' => $copy->accent_text_color,
                'border_color' => $copy->border_color,
                'columns' => $columns,
            ])
            ->assertRedirect();

        $saved = PrayerPosterTemplate::where('id', '!=', $source->id)->first();

        $this->assertSame('#101010', $saved->text_colors['title']);
        $this->assertSame('hijri_miladi_compact', $saved->display_options['day_label_layout']);
        $this->assertSame('finnish', $saved->display_options['day_label_weekday_language']);
        $this->assertSame('', $saved->display_options['day_label_month_primary']);
        $this->assertNull($saved->date_text);
    }

    public function test_the_index_offers_both_ways_to_copy(): void
    {
        $source = $this->template();

        $this->actingAs($this->admin())
            ->get(route('admin.prayer-posters.index'))
            ->assertOk()
            ->assertSee('Copy to next month')
            ->assertSee('Copy &amp; edit', false)
            ->assertSee(route('admin.prayer-posters.duplicate', $source), false);
    }
}
