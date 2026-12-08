<?php

use App\Push\PrayerReminders;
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
// Schedule::call rather than Schedule::command, and deliberately not
// ->runInBackground(): both of those spawn a sub-process through proc_open,
// which shared hosting routinely disables in php.ini. Calling the command
// in-process needs nothing but the cron line itself, and with one task a
// minute there is nothing a sub-process would have bought.
Schedule::call(fn () => Artisan::call('push:prayer-reminders'))
    ->everyMinute()
    ->name('push-prayer-reminders')
    ->withoutOverlapping(5);

// Delivery claims are a dedupe ledger, not history.
Schedule::call(fn () => app(PrayerReminders::class)->pruneDeliveries())
    ->dailyAt('03:20')
    ->name('push-deliveries-prune');
