<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('push_subscription_id')->constrained()->cascadeOnDelete();

            // '2026-08-30:asr:15' — one reminder per prayer per day per browser.
            // The unique index is what makes that true: two dispatcher runs
            // overlapping cannot both insert, so nobody is buzzed twice.
            $table->string('dedupe_key', 120);
            $table->timestamp('created_at')->nullable();

            $table->unique(['push_subscription_id', 'dedupe_key'], 'push_deliveries_sub_key_unique');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_deliveries');
    }
};
