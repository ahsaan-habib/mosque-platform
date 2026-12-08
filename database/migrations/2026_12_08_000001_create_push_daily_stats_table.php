<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per day, kept for good. `push_deliveries` is a dedupe ledger
        // pruned after a week; this is the history the admin page reads.
        Schema::create('push_daily_stats', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            // Accepted by the browser's push service.
            $table->unsignedInteger('sent')->default(0);
            // Rejected but kept for another try.
            $table->unsignedInteger('failed')->default(0);
            // Rejected for good: the browser unsubscribed, so the row was deleted.
            $table->unsignedInteger('removed')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_daily_stats');
    }
};
