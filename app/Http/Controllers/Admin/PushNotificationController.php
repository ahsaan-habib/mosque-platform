<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PushSubscription;
use App\Push\PrayerReminders;
use App\Push\PushStats;
use App\Push\WebPushSender;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Is push working, who is subscribed, and how much has been sent.
 */
class PushNotificationController extends Controller
{
    /** Cron runs the reminder command every minute; allow for one late tick. */
    protected const SCHEDULER_STALE_AFTER_MINUTES = 3;

    public function index(PrayerReminders $reminders)
    {
        $subscriptions = PushSubscription::query()->get();
        $lastRun = PushStats::lastSchedulerRun();

        return view('admin.notifications.index', [
            'health' => [
                'configured' => WebPushSender::configured(),
                'lastRun' => $lastRun,
                'schedulerRunning' => $lastRun !== null
                    && $lastRun->greaterThan(now()->subMinutes(self::SCHEDULER_STALE_AFTER_MINUTES)),
                'lastDelivery' => $subscriptions->max('last_delivered_at'),
                'statsTableReady' => Schema::hasTable('push_daily_stats'),
            ],
            'subscribers' => [
                'total' => $subscriptions->count(),
                'signedIn' => $subscriptions->whereNotNull('user_id')->count(),
                'guests' => $subscriptions->whereNull('user_id')->count(),
                'reachedThisWeek' => $subscriptions
                    ->filter(fn (PushSubscription $s) => $s->last_delivered_at?->greaterThan(now()->subWeek()))
                    ->count(),
                'failing' => $subscriptions->where('failure_count', '>', 0)->count(),
                'newThisMonth' => $subscriptions
                    ->filter(fn (PushSubscription $s) => $s->created_at?->greaterThan(now()->subDays(30)))
                    ->count(),
            ],
            'byBrowser' => $this->byBrowser($subscriptions),
            'byPrayer' => $this->byPrayer($subscriptions, $reminders),
            'byAdvance' => $subscriptions
                ->countBy(fn (PushSubscription $s) => (int) $s->advance_minutes)
                ->sortKeys(),
            ...$this->history(),
            'recentReminders' => $this->recentReminders(),
        ]);
    }

    /**
     * The push service a browser uses is in its endpoint's host, which is the
     * only hint of the browser a subscription carries.
     */
    protected function byBrowser(Collection $subscriptions): Collection
    {
        return $subscriptions
            ->countBy(function (PushSubscription $s) {
                $host = (string) parse_url($s->endpoint, PHP_URL_HOST);

                return match (true) {
                    str_contains($host, 'fcm.googleapis.com'), str_contains($host, 'android.googleapis.com') => 'Chrome / Edge / Android',
                    str_contains($host, 'push.apple.com') => 'Safari / iPhone',
                    str_contains($host, 'mozilla.com') => 'Firefox',
                    str_contains($host, 'notify.windows.com') => 'Edge (Windows)',
                    default => 'Other',
                };
            })
            ->sortDesc();
    }

    protected function byPrayer(Collection $subscriptions, PrayerReminders $reminders): array
    {
        $counts = array_fill_keys((array) config('push.prayers'), 0);

        foreach ($subscriptions as $subscription) {
            foreach ($reminders->wantedPrayers($subscription) as $prayer) {
                $counts[$prayer]++;
            }
        }

        return $counts;
    }

    /**
     * Daily send counts, kept for good. Empty until the stats table exists and
     * the first push after this release has gone out.
     */
    protected function history(): array
    {
        if (! Schema::hasTable('push_daily_stats')) {
            return ['daily' => collect(), 'totals' => null];
        }

        return [
            'daily' => DB::table('push_daily_stats')->orderByDesc('date')->limit(30)->get(),
            'totals' => DB::table('push_daily_stats')
                ->selectRaw('COALESCE(SUM(sent), 0) as sent, COALESCE(SUM(failed), 0) as failed, COALESCE(SUM(removed), 0) as removed, MIN(date) as since')
                ->first(),
        ];
    }

    /**
     * Reminders handed to the sender in the last week, per day and prayer,
     * read from the dedupe ledger ('2026-12-08:asr:15'). It is pruned after a
     * week, so this covers the time before the daily stats existed too.
     */
    protected function recentReminders(): Collection
    {
        $prayers = (array) config('push.prayers');

        return DB::table('push_deliveries')
            ->where('created_at', '>=', now()->subWeek())
            ->pluck('dedupe_key')
            ->map(fn (string $key) => explode(':', $key))
            ->filter(fn (array $parts) => count($parts) >= 2 && in_array($parts[1], $prayers, true))
            ->groupBy(fn (array $parts) => $parts[0])
            ->map(fn (Collection $rows) => $rows->countBy(fn (array $parts) => $parts[1])->all())
            ->sortKeysDesc();
    }
}
