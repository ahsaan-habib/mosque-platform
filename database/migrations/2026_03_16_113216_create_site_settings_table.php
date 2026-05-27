<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('hero_tagline')->nullable();
            $table->string('location')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('address')->nullable();
            $table->longText('about_text')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('donation_image_path')->nullable();
            $table->string('live_prayer_background_path')->nullable();
            $table->string('livestream_url')->nullable();
            $table->string('donation_url')->nullable();
            $table->string('donation_section_title')->nullable();
            $table->text('donation_section_text')->nullable();
            $table->string('donation_page_title')->nullable();
            $table->longText('donation_page_text')->nullable();
            $table->string('donation_account_number')->nullable();
            $table->text('donation_reference_notice')->nullable();
            $table->text('donation_hadith_arabic')->nullable();
            $table->string('donation_hadith_source')->nullable();
            $table->longText('donation_tafsir')->nullable();
            $table->string('map_section_title')->nullable();
            $table->text('map_section_text')->nullable();
            $table->string('map_link')->nullable();
            $table->text('map_embed_url')->nullable();
            $table->json('social_links')->nullable();
            $table->datetimes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
