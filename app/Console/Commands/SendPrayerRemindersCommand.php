<?php

namespace App\Console\Commands;

use App\Push\PrayerReminders;
use App\Push\PushStats;
use App\Push\WebPushSender;
use Illuminate\Console\Command;

class SendPrayerRemindersCommand extends Command
{
    protected $signature = 'push:prayer-reminders {--prune : Also drop delivery claims older than a week}';

    protected $description = 'Send the prayer reminders that are due right now';

    public function handle(PrayerReminders $reminders): int
    {
        // Before anything can return early: the admin page reads this to tell
        // whether cron is running at all.
        PushStats::heartbeat();

        if (! WebPushSender::configured()) {
            $this->warn('No VAPID key pair configured — run: php artisan push:vapid-keys --write');

            return self::SUCCESS;
        }

        $result = $reminders->dispatch();

        if ($this->option('prune')) {
            $reminders->pruneDeliveries();
        }

        if ($result['due'] > 0) {
            $this->info("Prayer reminders due: {$result['due']}, delivered: {$result['sent']}.");
        }

        return self::SUCCESS;
    }
}
