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
        Schema::create('prayer_timings', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->string('day_label')->nullable();
            $table->unsignedSmallInteger('hijri_year')->nullable();
            $table->unsignedTinyInteger('hijri_month')->nullable();
            $table->unsignedTinyInteger('hijri_day')->nullable();
            $table->string('hijri_month_name')->nullable();
            $table->unsignedSmallInteger('generated_year')->nullable();
            $table->time('fajr');
            $table->time('sunrise');
            $table->time('dhuhr');
            $table->time('asr');
            $table->time('maghrib');
            $table->time('isha');
            $table->string('hijri_label')->nullable();
            $table->string('special_label')->nullable();
            $table->boolean('is_manual_override')->default(false);
            $table->time('jumuah')->nullable();
            $table->text('notes')->nullable();
            $table->datetimes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_timings');
    }
};
