<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('endpoint', 500)->unique();
            $table->string('p256dh_key', 255)->nullable();
            $table->string('auth_token', 100)->nullable();
            // Which prayers: fajr, sunrise, dhuhr, asr, maghrib, isha (JSON array)
            $table->json('prayer_filters')->nullable();
            $table->unsignedSmallInteger('advance_minutes')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_subscriptions');
    }
};
