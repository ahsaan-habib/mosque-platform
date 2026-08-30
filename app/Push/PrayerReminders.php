<?php

namespace App\Push;

use App\Models\PrayerTiming;
use App\Models\PushSubscription;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

/**
 * Decides which prayer reminders are due right now and hands them to the sender.
 *
 * Run once a minute. Every reminder is claimed in `push_deliveries` before it
 * is sent, so a slow run overlapping the next one cannot buzz the same phone
 * twice — the unique index decides rather than a check-then-write.
 */
class PrayerReminders
{
    public function __construct(protected WebPushSender $sender)
    {
    }

    /**
     * @return array{sent: int, due: int}
     */
    public function dispatch(?CarbonImmutable $now = null): array
    {
        $now = ($now ?? CarbonImmutable::now(config('mosque.timezone')))
            ->setTimezone(config('mosque.timezone'));

        if (! WebPushSender::configured()) {
            return ['sent' => 0, 'due' => 0];
        }

        $subscriptions = PushSubscription::query()->get();

        if ($subscriptions->isEmpty()) {
            return ['sent' => 0, 'due' => 0];
        }

        // Yesterday is in range because an Isha late in the evening with an
        // hour's notice is still "yesterday's" row just after midnight; tomorrow
        // because a Fajr before dawn is reached from the evening before.
        $moments = $this->prayerMoments($now);

        if ($moments->isEmpty()) {
            return ['sent' => 0, 'due' => 0];
        }

        $due = [];

        foreach ($subscriptions as $subscription) {
            $reminder = $this->dueReminder($subscription, $moments, $now);

            if ($reminder === null) {
                continue;
            }

            // Claim before sending: a reminder is worth missing, never worth
            // repeating, and there is no second chance inside its window.
            if (! $this->claim($subscription, $reminder['dedupe_key'])) {
                continue;
            }

            $due[$subscription->id] = $reminder;
        }

        if ($due === []) {
            return ['sent' => 0, 'due' => 0];
        }

        $sent = $this->sender->sendMany(
            $subscriptions->filter(fn (PushSubscription $s) => isset($due[$s->id])),
            fn (PushSubscription $s) => $due[$s->id]['payload'] ?? null
        );

        return ['sent' => $sent, 'due' => count($due)];
    }

    /**
     * Every prayer moment near enough to `now` to still be worth a reminder,
     * as [prayer key, date string, absolute time].
     */
    protected function prayerMoments(CarbonImmutable $now): Collection
    {
        $timings = PrayerTiming::query()
            ->whereBetween('date', [
                $now->subDay()->toDateString(),
                $now->addDay()->toDateString(),
            ])
            ->get();

        $prayers = (array) config('push.prayers');
        $moments = collect();

        foreach ($timings as $timing) {
            $date = $timing->date?->format('Y-m-d');

            if (! $date) {
                continue;
            }

            foreach ($prayers as $prayer) {
                $time = $timing->{$prayer};

                if (blank($time)) {
                    continue;
                }

                // A Friday Dhuhr is Jumuah, and the congregation gathers at the
                // Jumuah time when the mosque has set one — reminding people
                // about the Dhuhr they are not praying together is the wrong hour.
                if ($prayer === 'dhuhr' && filled($timing->jumuah) && $timing->date?->isFriday()) {
                    $time = $timing->jumuah;
                }

                $moments->push([
                    'prayer' => $prayer,
                    'date'   => $date,
                    'jumuah' => $prayer === 'dhuhr' && filled($timing->jumuah) && $timing->date?->isFriday(),
                    'clock'  => substr((string) $time, 0, 5),
                    'at'     => CarbonImmutable::parse($date.' '.substr((string) $time, 0, 8), config('mosque.timezone')),
                ]);
            }
        }

        return $moments;
    }

    /**
     * The single reminder this subscription is owed right now, if any.
     */
    protected function dueReminder(PushSubscription $subscription, Collection $moments, CarbonImmutable $now): ?array
    {
        $advance = $this->advanceMinutes($subscription);
        $window  = max(1, (int) config('push.window_minutes'));
        $wanted  = $this->wantedPrayers($subscription);

        foreach ($moments as $moment) {
            if (! in_array($moment['prayer'], $wanted, true)) {
                continue;
            }

            $notifyAt = $moment['at']->subMinutes($advance);

            // At or just past the moment, never before it, and never dragged
            // forward from an hour ago by a cron that did not run.
            if ($notifyAt->greaterThan($now) || $notifyAt->lessThanOrEqualTo($now->subMinutes($window))) {
                continue;
            }

            return [
                'dedupe_key' => $moment['date'].':'.$moment['prayer'].':'.$advance,
                'payload'    => $this->payload($moment, $advance, $subscription),
            ];
        }

        return null;
    }

    protected function payload(array $moment, int $advance, PushSubscription $subscription): array
    {
        $locale = $subscription->user?->preferred_language;
        $locale = in_array($locale, (array) config('mosque.locales'), true)
            ? $locale
            : config('app.fallback_locale', 'en');

        $label = Lang::get('ui.prayer.'.($moment['jumuah'] ? 'jumuah' : $moment['prayer']), [], $locale);

        $body = $advance > 0
            ? Lang::get('ui.push.before', ['prayer' => $label, 'minutes' => $advance, 'time' => $moment['clock']], $locale)
            : Lang::get('ui.push.now', ['prayer' => $label, 'time' => $moment['clock']], $locale);

        return [
            'title' => Lang::get('ui.push.title', ['mosque' => config('mosque.name')], $locale),
            'body'  => $body,
            'tag'   => 'prayer-'.$moment['prayer'],
            'url'   => route('prayer.live'),
            'icon'  => '/branding/mosque-logo.png',
        ];
    }

    protected function advanceMinutes(PushSubscription $subscription): int
    {
        $advance  = (int) ($subscription->advance_minutes ?? config('push.default_advance_minutes'));
        $choices  = (array) config('push.advance_choices');

        return in_array($advance, $choices, true) ? $advance : (int) config('push.default_advance_minutes');
    }

    /**
     * `prayer_filters` may be a list of prayer keys or a keyed map of booleans;
     * both shapes have been written by the browser, so both are read.
     */
    protected function wantedPrayers(PushSubscription $subscription): array
    {
        $filters = $subscription->prayer_filters;
        $prayers = (array) config('push.prayers');

        if (! is_array($filters) || $filters === []) {
            // Nothing chosen means every prayer but Sunrise, which is a moment
            // in the sky rather than a congregation.
            return array_values(array_diff($prayers, ['sunrise']));
        }

        if (array_is_list($filters)) {
            return array_values(array_intersect($prayers, array_map('strval', $filters)));
        }

        return array_values(array_filter(
            $prayers,
            fn (string $prayer) => filter_var($filters[$prayer] ?? false, FILTER_VALIDATE_BOOLEAN)
        ));
    }

    /**
     * Claim a reminder. False means somebody already has it.
     */
    protected function claim(PushSubscription $subscription, string $dedupeKey): bool
    {
        try {
            return DB::table('push_deliveries')->insertOrIgnore([
                'push_subscription_id' => $subscription->id,
                'dedupe_key'           => $dedupeKey,
                'created_at'           => now(),
            ]) === 1;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Delivery claims older than a week say nothing useful and are only an
     * index to keep warm.
     */
    public function pruneDeliveries(): int
    {
        return DB::table('push_deliveries')
            ->where('created_at', '<', now()->subWeek())
            ->delete();
    }
}
