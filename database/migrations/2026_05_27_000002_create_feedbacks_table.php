<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->unsignedTinyInteger('rating')->nullable(); // 1–5 stars
            $table->string('category', 40)->default('general');
            // general | prayer-times | events | facilities | website | suggestion | other
            $table->text('message');
            $table->string('locale', 10)->default('en');
            $table->boolean('is_reviewed')->default(false);
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
