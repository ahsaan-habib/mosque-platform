<?php

namespace Tests\Feature;

use App\Models\PushSubscription;
use App\Models\User;
use App\Push\PushStats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminPushNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function subscription(array $attributes = []): PushSubscription
    {
        return PushSubscription::create($attributes + [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/'.uniqid(),
            'p256dh_key' => 'key',
            'auth_token' => 'auth',
            'advance_minutes' => 15,
        ]);
    }

    public function test_the_reminder_command_records_that_cron_ran(): void
    {
        $this->assertNull(PushStats::lastSchedulerRun());

        $this->artisan('push:prayer-reminders')->assertSuccessful();

        $this->assertNotNull(PushStats::lastSchedulerRun());
    }

    public function test_send_outcomes_add_up_in_one_row_per_day(): void
    {
        PushStats::record(3, 1, 0);
        PushStats::record(2, 0, 1);
        PushStats::record(0, 0, 0);

        $rows = DB::table('push_daily_stats')->get();

        $this->assertCount(1, $rows);
        $this->assertSame([5, 1, 1], [(int) $rows[0]->sent, (int) $rows[0]->failed, (int) $rows[0]->removed]);
    }

    public function test_admin_sees_health_subscribers_and_history(): void
    {
        Cache::forever(PushStats::HEARTBEAT_KEY, now()->toIso8601String());

        $member = User::factory()->create();
        $this->subscription(['user_id' => $member->id, 'last_delivered_at' => now()->subDay()]);
        $this->subscription(['endpoint' => 'https://web.push.apple.com/abc', 'failure_count' => 2]);

        $sub = $this->subscription();
        DB::table('push_deliveries')->insert([
            ['push_subscription_id' => $sub->id, 'dedupe_key' => now()->toDateString().':asr:15', 'created_at' => now()],
        ]);
        PushStats::record(7, 0, 0);

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('✓ Running')
            ->assertSee('Devices subscribed')
            ->assertSee('Safari / iPhone')
            ->assertSee('Chrome / Edge / Android')
            ->assertSee('Reminders due in the last 7 days');

        $this->assertSame(3, PushSubscription::count());
    }

    public function test_a_stale_heartbeat_shows_cron_as_not_running(): void
    {
        Cache::forever(PushStats::HEARTBEAT_KEY, now()->subHour()->toIso8601String());

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('✗ Not running');
    }

    public function test_the_page_is_for_admins_only(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get(route('admin.notifications.index'))
            ->assertForbidden();
    }
}
