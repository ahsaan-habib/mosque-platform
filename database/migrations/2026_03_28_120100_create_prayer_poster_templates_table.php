<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prayer_poster_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('location_text')->nullable();
            $table->string('date_text')->nullable();
            $table->text('footer_text')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->json('columns');
            $table->string('header_background_color', 20)->default('#67c587');
            $table->string('header_text_color', 20)->default('#111827');
            $table->string('body_text_color', 20)->default('#111827');
            $table->string('accent_text_color', 20)->default('#d92222');
            $table->string('border_color', 20)->default('#6b7280');
            $table->datetimes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prayer_poster_templates');
    }
};
