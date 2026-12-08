<?php

namespace App\Push;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * What the admin page needs to say whether push is working: when the
 * scheduler last ran, and how many pushes went out each day.
 *
 * Bookkeeping only. Nothing here may stop a reminder from being sent, so every
 * write swallows its own failure (a missing table on a server that has not
 * migrated yet, a cache that is down).
 */
class PushStats
{
    public const HEARTBEAT_KEY = 'push.scheduler.last_run_at';

    /** Called on every run of the reminder command, i.e. once a minute from cron. */
    public static function heartbeat(): void
    {
        try {
            Cache::forever(self::HEARTBEAT_KEY, now()->toIso8601String());
        } catch (Throwable $e) {
            Log::info('Push scheduler heartbeat not stored.', ['error' => $e->getMessage()]);
        }
    }

    public static function lastSchedulerRun(): ?CarbonImmutable
    {
        try {
            $value = Cache::get(self::HEARTBEAT_KEY);
        } catch (Throwable) {
            return null;
        }

        return $value ? CarbonImmutable::parse($value) : null;
    }

    /**
     * Add one send's outcome to today's row.
     */
    public static function record(int $sent, int $failed = 0, int $removed = 0): void
    {
        if ($sent === 0 && $failed === 0 && $removed === 0) {
            return;
        }

        $date = now(config('mosque.timezone'))->toDateString();

        try {
            DB::table('push_daily_stats')->insertOrIgnore([
                'date' => $date,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('push_daily_stats')
                ->where('date', $date)
                ->incrementEach(
                    ['sent' => $sent, 'failed' => $failed, 'removed' => $removed],
                    ['updated_at' => now()]
                );
        } catch (Throwable $e) {
            Log::info('Push stats not recorded.', ['error' => $e->getMessage()]);
        }
    }
}
