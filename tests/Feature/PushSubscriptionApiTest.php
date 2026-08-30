<?php

namespace Tests\Feature;

use App\Models\PushSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PushSubscriptionApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'push.vapid.public_key'  => 'BLmfnAnR9JHg_Jb9GW5HbJMS89vgiHkugD-9YDuDLVZdAkkfLfmocnsgcka4flGwMISh3m7K7m17dO118Cdcn_w',
            'push.vapid.private_key' => 'LaPjBj45cQSZ473oohoPN1hOUFajIl_TsvQUlrsE--A',
        ]);
    }

    public function test_the_config_endpoint_hands_the_browser_the_public_key(): void
    {
        $this->getJson('/api/notifications/config')
            ->assertOk()
            ->assertJson(['configured' => true])
            ->assertJsonPath('public_key', config('push.vapid.public_key'))
            ->assertJsonPath('default_advance', (int) config('push.default_advance_minutes'));
    }

    public function test_it_says_plainly_when_no_key_pair_is_configured(): void
    {
        config(['push.vapid.public_key' => null, 'push.vapid.private_key' => null]);

        $this->getJson('/api/notifications/config')
            ->assertOk()
            ->assertJson(['configured' => false, 'public_key' => null]);
    }

    public function test_a_subscription_without_its_keys_is_refused(): void
    {
        $this->postJson('/api/notifications/subscribe', [
            'endpoint' => 'https://push.example/a',
        ])->assertStatus(422);
    }

    public function test_it_stores_a_subscription_with_the_chosen_advance(): void
    {
        $this->postJson('/api/notifications/subscribe', [
            'endpoint'        => 'https://push.example/a',
            'p256dh_key'      => 'p256dh',
            'auth_token'      => 'auth',
            'advance_minutes' => 30,
            'prayer_filters'  => ['fajr', 'asr'],
        ])->assertOk()->assertJson(['ok' => true, 'advance_minutes' => 30]);

        $subscription = PushSubscription::firstWhere('endpoint', 'https://push.example/a');

        $this->assertSame(30, $subscription->advance_minutes);
        $this->assertSame(['fajr', 'asr'], $subscription->prayer_filters);
    }

    public function test_an_advance_choice_the_server_does_not_offer_is_refused(): void
    {
        $this->postJson('/api/notifications/subscribe', [
            'endpoint'        => 'https://push.example/a',
            'p256dh_key'      => 'p256dh',
            'auth_token'      => 'auth',
            'advance_minutes' => 7,
        ])->assertStatus(422);
    }

    public function test_resubscribing_the_same_browser_updates_one_row(): void
    {
        $payload = [
            'endpoint'   => 'https://push.example/a',
            'p256dh_key' => 'p256dh',
            'auth_token' => 'auth',
        ];

        $this->postJson('/api/notifications/subscribe', $payload + ['advance_minutes' => 15])->assertOk();
        $this->postJson('/api/notifications/subscribe', $payload + ['advance_minutes' => 30])->assertOk();

        $this->assertSame(1, PushSubscription::count());
        $this->assertSame(30, PushSubscription::first()->advance_minutes);
    }

    public function test_changing_the_advance_afterwards_reaches_the_stored_subscription(): void
    {
        $this->postJson('/api/notifications/subscribe', [
            'endpoint'        => 'https://push.example/a',
            'p256dh_key'      => 'p256dh',
            'auth_token'      => 'auth',
            'advance_minutes' => 10,
        ])->assertOk();

        $this->postJson('/api/notifications/filters', [
            'endpoint'        => 'https://push.example/a',
            'advance_minutes' => 15,
            'prayer_filters'  => ['fajr', 'maghrib'],
        ])->assertOk()->assertJson(['ok' => true, 'advance_minutes' => 15]);

        $subscription = PushSubscription::first();

        $this->assertSame(15, $subscription->advance_minutes);
        $this->assertSame(['fajr', 'maghrib'], $subscription->prayer_filters);
    }

    public function test_changing_settings_for_an_endpoint_the_server_forgot_says_so(): void
    {
        $this->postJson('/api/notifications/filters', [
            'endpoint'        => 'https://push.example/gone',
            'advance_minutes' => 15,
        ])->assertStatus(404)->assertJson(['reason' => 'unknown_subscription']);
    }

    public function test_unsubscribing_removes_the_row(): void
    {
        $this->postJson('/api/notifications/subscribe', [
            'endpoint'   => 'https://push.example/a',
            'p256dh_key' => 'p256dh',
            'auth_token' => 'auth',
        ])->assertOk();

        $this->postJson('/api/notifications/unsubscribe', ['endpoint' => 'https://push.example/a'])->assertOk();

        $this->assertSame(0, PushSubscription::count());
    }

    public function test_a_test_push_is_a_sentence_rather_than_a_dead_button_when_unconfigured(): void
    {
        config(['push.vapid.public_key' => null, 'push.vapid.private_key' => null]);

        $this->postJson('/api/notifications/test', ['endpoint' => 'https://push.example/a'])
            ->assertStatus(503)
            ->assertJson(['reason' => 'not_configured']);
    }
}
