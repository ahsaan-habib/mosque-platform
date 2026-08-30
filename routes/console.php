<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ── Prayer reminders ──────────────────────────────────────────────────────────
// Every minute, because a reminder is only worth anything at its own minute.
// Overlapping runs are refused: the claim in `push_deliveries` already stops a
// double buzz, and a second dispatcher adds nothing but load.
// Deliberately NOT ->runInBackground(): that shells out through proc_open,
// which shared hosting routinely disables, and with a single per-minute task
// it buys nothing. Running in-process works everywhere.
Schedule::command('push:prayer-reminders')
    ->everyMinute()
    ->withoutOverlapping(5);

// Delivery claims are a dedupe ledger, not history.
Schedule::call(fn () => app(\App\Push\PrayerReminders::class)->pruneDeliveries())
    ->dailyAt('03:20')
    ->name('push-deliveries-prune');
