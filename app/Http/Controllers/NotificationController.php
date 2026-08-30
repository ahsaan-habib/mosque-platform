<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use App\Push\WebPushSender;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NotificationController extends Controller
{
    public function __construct(protected WebPushSender $sender)
    {
    }

    /**
     * What the browser needs before it can subscribe: the VAPID public key,
     * and — when there is none — an honest answer that says so, because a
     * switch that silently does nothing is the worst of the three states.
     */
    public function config()
    {
        return response()->json([
            'configured'       => WebPushSender::configured(),
            'public_key'       => WebPushSender::publicKey(),
            'advance_choices'  => array_values((array) config('push.advance_choices')),
            'default_advance'  => (int) config('push.default_advance_minutes'),
            'prayers'          => array_values((array) config('push.prayers')),
        ]);
    }

    /**
     * Save a Web Push subscription. Called after the browser has handed back a
     * PushSubscription from `pushManager.subscribe()` — its keys are what make
     * an encrypted payload deliverable, so they are required, not optional.
     */
    public function subscribe(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'endpoint'         => ['required', 'string', 'max:500'],
            'p256dh_key'       => ['required', 'string', 'max:255'],
            'auth_token'       => ['required', 'string', 'max:100'],
            'content_encoding' => ['nullable', 'string', 'max:20'],
        ]);

        $subscription = PushSubscription::query()->updateOrCreate(
            ['endpoint' => $data['endpoint']],
            [
                // One browser is one row: a shared device where two people sign
                // in in turn hands the subscription over rather than leaving the
                // first person's reminders arriving on somebody else's screen.
                'user_id'          => $request->user()?->id,
                'p256dh_key'       => $data['p256dh_key'],
                'auth_token'       => $data['auth_token'],
                'content_encoding' => $data['content_encoding'] ?? 'aes128gcm',
                'prayer_filters'   => $this->normalizeFilters($data['prayer_filters'] ?? null),
                'advance_minutes'  => $this->normalizeAdvance($data['advance_minutes'] ?? null),
                'failure_count'    => 0,
            ]
        );

        return response()->json([
            'ok'              => true,
            'id'              => $subscription->id,
            'advance_minutes' => $subscription->advance_minutes,
            'prayer_filters'  => $subscription->prayer_filters,
        ]);
    }

    public function unsubscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:500'],
        ]);

        PushSubscription::query()->where('endpoint', $data['endpoint'])->delete();

        return response()->json(['ok' => true]);
    }

    /**
     * Change which prayers a browser hears about and how long beforehand.
     */
    public function updateFilters(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'endpoint' => ['required', 'string', 'max:500'],
        ]);

        $subscription = PushSubscription::query()->where('endpoint', $data['endpoint'])->first();

        if (! $subscription) {
            return response()->json(['ok' => false, 'reason' => 'unknown_subscription'], 404);
        }

        $subscription->update([
            'user_id'         => $request->user()?->id ?? $subscription->user_id,
            'prayer_filters'  => $this->normalizeFilters($data['prayer_filters'] ?? null),
            'advance_minutes' => $this->normalizeAdvance($data['advance_minutes'] ?? null),
        ]);

        return response()->json([
            'ok'              => true,
            'advance_minutes' => $subscription->advance_minutes,
            'prayer_filters'  => $subscription->prayer_filters,
        ]);
    }

    /**
     * Send one real push to this browser, so somebody can prove the whole path
     * works — VAPID keys, the push service, the service worker — rather than
     * being shown a local notification that proves only that the tab is open.
     */
    public function test(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:500'],
        ]);

        if (! WebPushSender::configured()) {
            return response()->json([
                'ok'     => false,
                'reason' => 'not_configured',
            ], 503);
        }

        $subscription = PushSubscription::query()->where('endpoint', $data['endpoint'])->first();

        if (! $subscription) {
            return response()->json(['ok' => false, 'reason' => 'unknown_subscription'], 404);
        }

        $minutes = $subscription->advance_minutes;

        $sent = $this->sender->send($subscription, [
            'title' => __('ui.push.title', ['mosque' => config('mosque.name')]),
            'body'  => $minutes > 0
                ? __('ui.push.before', [
                    'prayer'  => __('ui.prayer.asr'),
                    'minutes' => $minutes,
                    'time'    => now(config('mosque.timezone'))->addMinutes($minutes)->format('H:i'),
                ])
                : __('ui.push.now', [
                    'prayer' => __('ui.prayer.asr'),
                    'time'   => now(config('mosque.timezone'))->format('H:i'),
                ]),
            'tag' => 'prayer-test',
            'url' => route('prayer.live'),
        ]);

        return response()->json(['ok' => $sent], $sent ? 200 : 502);
    }

    /**
     * Shared rules for the two endpoints that accept preferences. The advance
     * choices come from config so the browser form and the server cannot drift.
     */
    protected function rules(): array
    {
        return [
            'advance_minutes' => ['nullable', 'integer', Rule::in((array) config('push.advance_choices'))],
            'prayer_filters'  => ['nullable', 'array'],
            'prayer_filters.*' => ['nullable'],
        ];
    }

    protected function normalizeAdvance(mixed $value): int
    {
        $choices = (array) config('push.advance_choices');
        $value   = is_numeric($value) ? (int) $value : null;

        return in_array($value, $choices, true)
            ? $value
            : (int) config('push.default_advance_minutes');
    }

    /**
     * Store filters as a plain list of prayer keys, whichever shape arrived —
     * a list from the settings form, a keyed map of booleans from the older
     * localStorage prefs. One shape in the column keeps the dispatcher honest.
     */
    protected function normalizeFilters(mixed $filters): array
    {
        $prayers = (array) config('push.prayers');

        if (! is_array($filters)) {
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
}
