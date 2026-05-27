<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addMissingColumns('pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('pages', 'title_fi')) {
                $table->string('title_fi')->nullable()->after('title');
            }
            if (! Schema::hasColumn('pages', 'title_en')) {
                $table->string('title_en')->nullable()->after('title_fi');
            }
            if (! Schema::hasColumn('pages', 'hero_title_fi')) {
                $table->string('hero_title_fi')->nullable()->after('hero_title');
            }
            if (! Schema::hasColumn('pages', 'hero_title_en')) {
                $table->string('hero_title_en')->nullable()->after('hero_title_fi');
            }
            if (! Schema::hasColumn('pages', 'hero_subtitle_fi')) {
                $table->string('hero_subtitle_fi')->nullable()->after('hero_subtitle');
            }
            if (! Schema::hasColumn('pages', 'hero_subtitle_en')) {
                $table->string('hero_subtitle_en')->nullable()->after('hero_subtitle_fi');
            }
            if (! Schema::hasColumn('pages', 'excerpt_fi')) {
                $table->text('excerpt_fi')->nullable()->after('excerpt');
            }
            if (! Schema::hasColumn('pages', 'excerpt_en')) {
                $table->text('excerpt_en')->nullable()->after('excerpt_fi');
            }
            if (! Schema::hasColumn('pages', 'body_fi')) {
                $table->longText('body_fi')->nullable()->after('body');
            }
            if (! Schema::hasColumn('pages', 'body_en')) {
                $table->longText('body_en')->nullable()->after('body_fi');
            }
            if (! Schema::hasColumn('pages', 'primary_cta_text_fi')) {
                $table->string('primary_cta_text_fi')->nullable()->after('primary_cta_text');
            }
            if (! Schema::hasColumn('pages', 'primary_cta_text_en')) {
                $table->string('primary_cta_text_en')->nullable()->after('primary_cta_text_fi');
            }
            if (! Schema::hasColumn('pages', 'secondary_cta_text_fi')) {
                $table->string('secondary_cta_text_fi')->nullable()->after('secondary_cta_text');
            }
            if (! Schema::hasColumn('pages', 'secondary_cta_text_en')) {
                $table->string('secondary_cta_text_en')->nullable()->after('secondary_cta_text_fi');
            }
            if (! Schema::hasColumn('pages', 'highlights_fi')) {
                $table->json('highlights_fi')->nullable()->after('highlights');
            }
            if (! Schema::hasColumn('pages', 'highlights_en')) {
                $table->json('highlights_en')->nullable()->after('highlights_fi');
            }
        }, [
            'title_fi',
            'title_en',
            'hero_title_fi',
            'hero_title_en',
            'hero_subtitle_fi',
            'hero_subtitle_en',
            'excerpt_fi',
            'excerpt_en',
            'body_fi',
            'body_en',
            'primary_cta_text_fi',
            'primary_cta_text_en',
            'secondary_cta_text_fi',
            'secondary_cta_text_en',
            'highlights_fi',
            'highlights_en',
        ]);

        $this->addMissingColumns('notices', function (Blueprint $table): void {
            if (! Schema::hasColumn('notices', 'title_fi')) {
                $table->string('title_fi')->nullable()->after('title');
            }
            if (! Schema::hasColumn('notices', 'title_en')) {
                $table->string('title_en')->nullable()->after('title_fi');
            }
            if (! Schema::hasColumn('notices', 'summary_fi')) {
                $table->text('summary_fi')->nullable()->after('summary');
            }
            if (! Schema::hasColumn('notices', 'summary_en')) {
                $table->text('summary_en')->nullable()->after('summary_fi');
            }
            if (! Schema::hasColumn('notices', 'content_fi')) {
                $table->longText('content_fi')->nullable()->after('content');
            }
            if (! Schema::hasColumn('notices', 'content_en')) {
                $table->longText('content_en')->nullable()->after('content_fi');
            }
        }, ['title_fi', 'title_en', 'summary_fi', 'summary_en', 'content_fi', 'content_en']);

        $this->addMissingColumns('announcements', function (Blueprint $table): void {
            if (! Schema::hasColumn('announcements', 'title_fi')) {
                $table->string('title_fi')->nullable()->after('title');
            }
            if (! Schema::hasColumn('announcements', 'title_en')) {
                $table->string('title_en')->nullable()->after('title_fi');
            }
            if (! Schema::hasColumn('announcements', 'summary_fi')) {
                $table->text('summary_fi')->nullable()->after('summary');
            }
            if (! Schema::hasColumn('announcements', 'summary_en')) {
                $table->text('summary_en')->nullable()->after('summary_fi');
            }
            if (! Schema::hasColumn('announcements', 'content_fi')) {
                $table->longText('content_fi')->nullable()->after('content');
            }
            if (! Schema::hasColumn('announcements', 'content_en')) {
                $table->longText('content_en')->nullable()->after('content_fi');
            }
        }, ['title_fi', 'title_en', 'summary_fi', 'summary_en', 'content_fi', 'content_en']);

        $this->addMissingColumns('events', function (Blueprint $table): void {
            if (! Schema::hasColumn('events', 'title_fi')) {
                $table->string('title_fi')->nullable()->after('title');
            }
            if (! Schema::hasColumn('events', 'title_en')) {
                $table->string('title_en')->nullable()->after('title_fi');
            }
            if (! Schema::hasColumn('events', 'summary_fi')) {
                $table->text('summary_fi')->nullable()->after('summary');
            }
            if (! Schema::hasColumn('events', 'summary_en')) {
                $table->text('summary_en')->nullable()->after('summary_fi');
            }
            if (! Schema::hasColumn('events', 'content_fi')) {
                $table->longText('content_fi')->nullable()->after('content');
            }
            if (! Schema::hasColumn('events', 'content_en')) {
                $table->longText('content_en')->nullable()->after('content_fi');
            }
            if (! Schema::hasColumn('events', 'location_fi')) {
                $table->string('location_fi')->nullable()->after('location');
            }
            if (! Schema::hasColumn('events', 'location_en')) {
                $table->string('location_en')->nullable()->after('location_fi');
            }
        }, ['title_fi', 'title_en', 'summary_fi', 'summary_en', 'content_fi', 'content_en', 'location_fi', 'location_en']);

        $this->addMissingColumns('gallery_photos', function (Blueprint $table): void {
            if (! Schema::hasColumn('gallery_photos', 'title_fi')) {
                $table->string('title_fi')->nullable()->after('title');
            }
            if (! Schema::hasColumn('gallery_photos', 'title_en')) {
                $table->string('title_en')->nullable()->after('title_fi');
            }
            if (! Schema::hasColumn('gallery_photos', 'caption_fi')) {
                $table->text('caption_fi')->nullable()->after('caption');
            }
            if (! Schema::hasColumn('gallery_photos', 'caption_en')) {
                $table->text('caption_en')->nullable()->after('caption_fi');
            }
        }, ['title_fi', 'title_en', 'caption_fi', 'caption_en']);

        $this->addMissingColumns('site_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('site_settings', 'site_name_fi')) {
                $table->string('site_name_fi')->nullable()->after('site_name');
            }
            if (! Schema::hasColumn('site_settings', 'site_name_en')) {
                $table->string('site_name_en')->nullable()->after('site_name_fi');
            }
            if (! Schema::hasColumn('site_settings', 'hero_tagline_fi')) {
                $table->string('hero_tagline_fi')->nullable()->after('hero_tagline');
            }
            if (! Schema::hasColumn('site_settings', 'hero_tagline_en')) {
                $table->string('hero_tagline_en')->nullable()->after('hero_tagline_fi');
            }
            if (! Schema::hasColumn('site_settings', 'location_fi')) {
                $table->string('location_fi')->nullable()->after('location');
            }
            if (! Schema::hasColumn('site_settings', 'location_en')) {
                $table->string('location_en')->nullable()->after('location_fi');
            }
            if (! Schema::hasColumn('site_settings', 'address_fi')) {
                $table->text('address_fi')->nullable()->after('address');
            }
            if (! Schema::hasColumn('site_settings', 'address_en')) {
                $table->text('address_en')->nullable()->after('address_fi');
            }
            if (! Schema::hasColumn('site_settings', 'about_text_fi')) {
                $table->longText('about_text_fi')->nullable()->after('about_text');
            }
            if (! Schema::hasColumn('site_settings', 'about_text_en')) {
                $table->longText('about_text_en')->nullable()->after('about_text_fi');
            }
            if (! Schema::hasColumn('site_settings', 'donation_section_title_fi')) {
                $table->string('donation_section_title_fi')->nullable()->after('donation_section_title');
            }
            if (! Schema::hasColumn('site_settings', 'donation_section_title_en')) {
                $table->string('donation_section_title_en')->nullable()->after('donation_section_title_fi');
            }
            if (! Schema::hasColumn('site_settings', 'donation_section_text_fi')) {
                $table->text('donation_section_text_fi')->nullable()->after('donation_section_text');
            }
            if (! Schema::hasColumn('site_settings', 'donation_section_text_en')) {
                $table->text('donation_section_text_en')->nullable()->after('donation_section_text_fi');
            }
            if (! Schema::hasColumn('site_settings', 'donation_page_title_fi')) {
                $table->string('donation_page_title_fi')->nullable()->after('donation_page_title');
            }
            if (! Schema::hasColumn('site_settings', 'donation_page_title_en')) {
                $table->string('donation_page_title_en')->nullable()->after('donation_page_title_fi');
            }
            if (! Schema::hasColumn('site_settings', 'donation_page_text_fi')) {
                $table->longText('donation_page_text_fi')->nullable()->after('donation_page_text');
            }
            if (! Schema::hasColumn('site_settings', 'donation_page_text_en')) {
                $table->longText('donation_page_text_en')->nullable()->after('donation_page_text_fi');
            }
            if (! Schema::hasColumn('site_settings', 'donation_reference_notice_fi')) {
                $table->text('donation_reference_notice_fi')->nullable()->after('donation_reference_notice');
            }
            if (! Schema::hasColumn('site_settings', 'donation_reference_notice_en')) {
                $table->text('donation_reference_notice_en')->nullable()->after('donation_reference_notice_fi');
            }
            if (! Schema::hasColumn('site_settings', 'donation_hadith_source_fi')) {
                $table->string('donation_hadith_source_fi')->nullable()->after('donation_hadith_source');
            }
            if (! Schema::hasColumn('site_settings', 'donation_hadith_source_en')) {
                $table->string('donation_hadith_source_en')->nullable()->after('donation_hadith_source_fi');
            }
            if (! Schema::hasColumn('site_settings', 'donation_tafsir_fi')) {
                $table->longText('donation_tafsir_fi')->nullable()->after('donation_tafsir');
            }
            if (! Schema::hasColumn('site_settings', 'donation_tafsir_en')) {
                $table->longText('donation_tafsir_en')->nullable()->after('donation_tafsir_fi');
            }
            if (! Schema::hasColumn('site_settings', 'map_section_title_fi')) {
                $table->string('map_section_title_fi')->nullable()->after('map_section_title');
            }
            if (! Schema::hasColumn('site_settings', 'map_section_title_en')) {
                $table->string('map_section_title_en')->nullable()->after('map_section_title_fi');
            }
            if (! Schema::hasColumn('site_settings', 'map_section_text_fi')) {
                $table->text('map_section_text_fi')->nullable()->after('map_section_text');
            }
            if (! Schema::hasColumn('site_settings', 'map_section_text_en')) {
                $table->text('map_section_text_en')->nullable()->after('map_section_text_fi');
            }
        }, [
            'site_name_fi',
            'site_name_en',
            'hero_tagline_fi',
            'hero_tagline_en',
            'location_fi',
            'location_en',
            'address_fi',
            'address_en',
            'about_text_fi',
            'about_text_en',
            'donation_section_title_fi',
            'donation_section_title_en',
            'donation_section_text_fi',
            'donation_section_text_en',
            'donation_page_title_fi',
            'donation_page_title_en',
            'donation_page_text_fi',
            'donation_page_text_en',
            'donation_reference_notice_fi',
            'donation_reference_notice_en',
            'donation_hadith_source_fi',
            'donation_hadith_source_en',
            'donation_tafsir_fi',
            'donation_tafsir_en',
            'map_section_title_fi',
            'map_section_title_en',
            'map_section_text_fi',
            'map_section_text_en',
        ]);

        $this->backfillExistingColumns('pages', [
            'title_fi' => 'title',
            'title_en' => 'title',
            'hero_title_fi' => 'hero_title',
            'hero_title_en' => 'hero_title',
            'hero_subtitle_fi' => 'hero_subtitle',
            'hero_subtitle_en' => 'hero_subtitle',
            'excerpt_fi' => 'excerpt',
            'excerpt_en' => 'excerpt',
            'body_fi' => 'body',
            'body_en' => 'body',
            'primary_cta_text_fi' => 'primary_cta_text',
            'primary_cta_text_en' => 'primary_cta_text',
            'secondary_cta_text_fi' => 'secondary_cta_text',
            'secondary_cta_text_en' => 'secondary_cta_text',
            'highlights_fi' => 'highlights',
            'highlights_en' => 'highlights',
        ]);

        $this->backfillExistingColumns('notices', [
            'title_fi' => 'title',
            'title_en' => 'title',
            'summary_fi' => 'summary',
            'summary_en' => 'summary',
            'content_fi' => 'content',
            'content_en' => 'content',
        ]);

        $this->backfillExistingColumns('announcements', [
            'title_fi' => 'title',
            'title_en' => 'title',
            'summary_fi' => 'summary',
            'summary_en' => 'summary',
            'content_fi' => 'content',
            'content_en' => 'content',
        ]);

        $this->backfillExistingColumns('events', [
            'title_fi' => 'title',
            'title_en' => 'title',
            'summary_fi' => 'summary',
            'summary_en' => 'summary',
            'content_fi' => 'content',
            'content_en' => 'content',
            'location_fi' => 'location',
            'location_en' => 'location',
        ]);

        $this->backfillExistingColumns('gallery_photos', [
            'title_fi' => 'title',
            'title_en' => 'title',
            'caption_fi' => 'caption',
            'caption_en' => 'caption',
        ]);

        $this->backfillExistingColumns('site_settings', [
            'site_name_fi' => 'site_name',
            'site_name_en' => 'site_name',
            'hero_tagline_fi' => 'hero_tagline',
            'hero_tagline_en' => 'hero_tagline',
            'location_fi' => 'location',
            'location_en' => 'location',
            'address_fi' => 'address',
            'address_en' => 'address',
            'about_text_fi' => 'about_text',
            'about_text_en' => 'about_text',
            'donation_section_title_fi' => 'donation_section_title',
            'donation_section_title_en' => 'donation_section_title',
            'donation_section_text_fi' => 'donation_section_text',
            'donation_section_text_en' => 'donation_section_text',
            'donation_page_title_fi' => 'donation_page_title',
            'donation_page_title_en' => 'donation_page_title',
            'donation_page_text_fi' => 'donation_page_text',
            'donation_page_text_en' => 'donation_page_text',
            'donation_reference_notice_fi' => 'donation_reference_notice',
            'donation_reference_notice_en' => 'donation_reference_notice',
            'donation_hadith_source_fi' => 'donation_hadith_source',
            'donation_hadith_source_en' => 'donation_hadith_source',
            'donation_tafsir_fi' => 'donation_tafsir',
            'donation_tafsir_en' => 'donation_tafsir',
            'map_section_title_fi' => 'map_section_title',
            'map_section_title_en' => 'map_section_title',
            'map_section_text_fi' => 'map_section_text',
            'map_section_text_en' => 'map_section_text',
        ]);
    }

    public function down(): void
    {
        $this->dropExistingColumns('site_settings', [
            'site_name_fi',
            'site_name_en',
            'hero_tagline_fi',
            'hero_tagline_en',
            'location_fi',
            'location_en',
            'address_fi',
            'address_en',
            'about_text_fi',
            'about_text_en',
            'donation_section_title_fi',
            'donation_section_title_en',
            'donation_section_text_fi',
            'donation_section_text_en',
            'donation_page_title_fi',
            'donation_page_title_en',
            'donation_page_text_fi',
            'donation_page_text_en',
            'donation_reference_notice_fi',
            'donation_reference_notice_en',
            'donation_hadith_source_fi',
            'donation_hadith_source_en',
            'donation_tafsir_fi',
            'donation_tafsir_en',
            'map_section_title_fi',
            'map_section_title_en',
            'map_section_text_fi',
            'map_section_text_en',
        ]);

        $this->dropExistingColumns('gallery_photos', ['title_fi', 'title_en', 'caption_fi', 'caption_en']);
        $this->dropExistingColumns('events', ['title_fi', 'title_en', 'summary_fi', 'summary_en', 'content_fi', 'content_en', 'location_fi', 'location_en']);
        $this->dropExistingColumns('announcements', ['title_fi', 'title_en', 'summary_fi', 'summary_en', 'content_fi', 'content_en']);
        $this->dropExistingColumns('notices', ['title_fi', 'title_en', 'summary_fi', 'summary_en', 'content_fi', 'content_en']);
        $this->dropExistingColumns('pages', [
            'title_fi',
            'title_en',
            'hero_title_fi',
            'hero_title_en',
            'hero_subtitle_fi',
            'hero_subtitle_en',
            'excerpt_fi',
            'excerpt_en',
            'body_fi',
            'body_en',
            'primary_cta_text_fi',
            'primary_cta_text_en',
            'secondary_cta_text_fi',
            'secondary_cta_text_en',
            'highlights_fi',
            'highlights_en',
        ]);
    }

    private function addMissingColumns(string $table, callable $callback, array $columns): void
    {
        if ($this->hasAnyMissingColumns($table, $columns)) {
            Schema::table($table, $callback);
        }
    }

    private function hasAnyMissingColumns(string $table, array $columns): bool
    {
        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return true;
            }
        }

        return false;
    }

    private function backfillExistingColumns(string $table, array $mappings): void
    {
        $updates = [];

        foreach ($mappings as $target => $source) {
            if (Schema::hasColumn($table, $target) && Schema::hasColumn($table, $source)) {
                $updates[$target] = DB::raw($source);
            }
        }

        if ($updates !== []) {
            DB::table($table)->update($updates);
        }
    }

    private function dropExistingColumns(string $table, array $columns): void
    {
        $existing = array_values(array_filter($columns, fn (string $column): bool => Schema::hasColumn($table, $column)));

        if ($existing !== []) {
            Schema::table($table, function (Blueprint $table) use ($existing): void {
                $table->dropColumn($existing);
            });
        }
    }
};
