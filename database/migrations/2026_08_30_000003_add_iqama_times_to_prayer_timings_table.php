<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prayer_timings', function (Blueprint $table) {
            // Nullable on purpose, and null is not "missing": it means the
            // mosque has not overridden this day, so the congregation time is
            // derived from the azan time by config/mosque.php. Writing the
            // derived value into the column instead would freeze today's rule
            // into every past row the moment somebody changed the offset.
            $table->time('iqama_fajr')->nullable()->after('isha');
            $table->time('iqama_dhuhr')->nullable()->after('iqama_fajr');
            $table->time('iqama_asr')->nullable()->after('iqama_dhuhr');
            $table->time('iqama_maghrib')->nullable()->after('iqama_asr');
            $table->time('iqama_isha')->nullable()->after('iqama_maghrib');
            $table->time('iqama_jumuah')->nullable()->after('iqama_isha');
            // No iqama_sunrise: sunrise is not a prayer and has no congregation.
        });
    }

    public function down(): void
    {
        Schema::table('prayer_timings', function (Blueprint $table) {
            $table->dropColumn([
                'iqama_fajr', 'iqama_dhuhr', 'iqama_asr',
                'iqama_maghrib', 'iqama_isha', 'iqama_jumuah',
            ]);
        });
    }
};
