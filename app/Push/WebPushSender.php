<?php

namespace App\Push;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Throwable;

/**
 * The one place that speaks the Web Push protocol.
 *
 * Everything here is allowed to fail: a push service is somebody else's
 * server, an endpoint expires without telling us, and a reminder that never
 * arrives must not take a scheduled command down with it. Callers get a
 * count back and no exceptions.
 */
class WebPushSender
{
    /**
     * Is a VAPID key pair configured? Without one nothing can be delivered,
     * and the UI says so rather than drawing a switch that does nothing.
     */
    public static function configured(): bool
    {
        return filled(config('push.vapid.public_key'))
            && filled(config('push.vapid.private_key'));
    }

    public static function publicKey(): ?string
    {
        return static::configured() ? config('push.vapid.public_key') : null;
    }

    /**
     * Deliver one payload to many subscriptions.
     *
     * @param  iterable<PushSubscription>  $subscriptions
     * @param  callable(PushSubscription): ?array  $payloadFor  null skips that subscription
     * @return int  how many the push service accepted
     */
    public function sendMany(iterable $subscriptions, callable $payloadFor): int
    {
        if (! static::configured()) {
            return 0;
        }

        try {
            $webPush = new WebPush(['VAPID' => [
                'subject'    => config('push.vapid.subject'),
                'publicKey'  => config('push.vapid.public_key'),
                'privateKey' => config('push.vapid.private_key'),
            ]], ['TTL' => config('push.ttl')]);

            $webPush->setReuseVAPIDHeaders(true);
        } catch (Throwable $e) {
            Log::warning('Web push could not be initialised.', ['error' => $e->getMessage()]);

            return 0;
        }

        /** @var array<string, PushSubscription> $byEndpoint */
        $byEndpoint = [];

        foreach ($subscriptions as $subscription) {
            $payload = $payloadFor($subscription);

            if ($payload === null) {
                continue;
            }

            $queued = $this->queue($webPush, $subscription, $payload);

            if ($queued) {
                $byEndpoint[$subscription->endpoint] = $subscription;
            }
        }

        if ($byEndpoint === []) {
            return 0;
        }

        $sent = 0;
        $failed = 0;
        $removed = 0;

        try {
            foreach ($webPush->flush() as $report) {
                $subscription = $byEndpoint[$report->getEndpoint()] ?? null;

                if ($report->isSuccess()) {
                    $sent++;
                    $subscription?->forceFill([
                        'failure_count'     => 0,
                        'last_delivered_at' => now(),
                    ])->save();

                    continue;
                }

                if ($this->handleFailure($subscription, $report->isSubscriptionExpired(), $report->getReason())) {
                    $removed++;
                } else {
                    $failed++;
                }
            }
        } catch (Throwable $e) {
            Log::warning('Web push flush failed.', ['error' => $e->getMessage()]);
        }

        PushStats::record($sent, $failed, $removed);

        return $sent;
    }

    /**
     * Deliver a single payload. Returns whether the push service accepted it.
     */
    public function send(PushSubscription $subscription, array $payload): bool
    {
        return $this->sendMany([$subscription], fn () => $payload) === 1;
    }

    protected function queue(WebPush $webPush, PushSubscription $subscription, array $payload): bool
    {
        // A subscription without its keys cannot receive an encrypted payload,
        // which is the only kind a browser will show.
        if (blank($subscription->p256dh_key) || blank($subscription->auth_token)) {
            return false;
        }

        try {
            $webPush->queueNotification(
                Subscription::create([
                    'endpoint'        => $subscription->endpoint,
                    'publicKey'       => $subscription->p256dh_key,
                    'authToken'       => $subscription->auth_token,
                    'contentEncoding' => $subscription->content_encoding ?: 'aes128gcm',
                ]),
                json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            );

            return true;
        } catch (Throwable $e) {
            Log::warning('Web push could not queue a notification.', [
                'subscription' => $subscription->id,
                'error'        => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * @return bool  whether the subscription was removed
     */
    protected function handleFailure(?PushSubscription $subscription, bool $expired, ?string $reason): bool
    {
        if (! $subscription) {
            return false;
        }

        // 404/410 is the push service saying the endpoint is gone for good.
        // There is nothing to retry, so the row goes rather than lingering.
        if ($expired) {
            $subscription->delete();

            return true;
        }

        $subscription->increment('failure_count');

        if ($subscription->failure_count >= (int) config('push.max_failures')) {
            $subscription->delete();

            return true;
        }

        Log::info('Web push delivery failed.', [
            'subscription' => $subscription->id,
            'reason'       => $reason,
        ]);

        return false;
    }
}
