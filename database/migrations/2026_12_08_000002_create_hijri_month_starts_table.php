<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The day each Hijri month began, as announced locally. Every day's
        // Hijri date in the timetable is counted from these, so a new year
        // needs about twelve dates instead of 365 hand-edited rows.
        Schema::create('hijri_month_starts', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('hijri_year');
            $table->unsignedTinyInteger('hijri_month');
            $table->date('starts_on')->unique();
            $table->timestamps();

            $table->unique(['hijri_year', 'hijri_month']);
        });

        // Default 2026 month starts, taken from published local monthly sheets
        // and the timetable rows that were already right. Each month comes out
        // 29 or 30 days long. Shaaban 1447 (January) is not known and is left
        // to the estimate.
        $starts = [
            [1447, 9, '2026-02-18'],
            [1447, 10, '2026-03-20'],
            [1447, 11, '2026-04-18'],
            [1447, 12, '2026-05-18'],
            [1448, 1, '2026-06-16'],
            [1448, 2, '2026-07-15'],
            [1448, 3, '2026-08-14'],
            [1448, 4, '2026-09-12'],
            [1448, 5, '2026-10-12'],
            [1448, 6, '2026-11-11'],
            [1448, 7, '2026-12-10'],
        ];

        DB::table('hijri_month_starts')->insert(array_map(fn (array $s) => [
            'hijri_year' => $s[0],
            'hijri_month' => $s[1],
            'starts_on' => $s[2],
            'created_at' => now(),
            'updated_at' => now(),
        ], $starts));
    }

    public function down(): void
    {
        Schema::dropIfExists('hijri_month_starts');
    }
};
