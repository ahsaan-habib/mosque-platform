<?php

namespace Tests\Feature;

use App\Models\PrayerTiming;
use App\Models\PushSubscription;
use App\Push\PrayerReminders;
use App\Push\WebPushSender;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PrayerPushRemindersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'mosque.timezone'   => 'UTC',
            'push.vapid.public_key'  => 'BLmfnAnR9JHg_Jb9GW5HbJMS89vgiHkugD-9YDuDLVZdAkkfLfmocnsgcka4flGwMISh3m7K7m17dO118Cdcn_w',
            'push.vapid.private_key' => 'LaPjBj45cQSZ473oohoPN1hOUFajIl_TsvQUlrsE--A',
        ]);
    }

    /** Records what it was asked to send instead of talking to a push service. */
    protected function stubSender(): WebPushSender
    {
        return new class extends WebPushSender
        {
            public array $sent = [];

            public function sendMany(iterable $subscriptions, callable $payloadFor): int
            {
                $count = 0;

                foreach ($subscriptions as $subscription) {
                    $payload = $payloadFor($subscription);

                    if ($payload !== null) {
                        $this->sent[] = $payload;
                        $count++;
                    }
                }

                return $count;
            }
        };
    }

    protected function timing(string $date = '2026-04-10'): PrayerTiming
    {
        return PrayerTiming::create([
            'date'    => $date,
            'fajr'    => '04:30:00',
            'sunrise' => '06:05:00',
            'dhuhr'   => '13:00:00',
            'asr'     => '16:45:00',
            'maghrib' => '20:20:00',
            'isha'    => '22:10:00',
        ]);
    }

    protected function subscription(array $attributes = []): PushSubscription
    {
        return PushSubscription::create(array_merge([
            'endpoint'        => 'https://push.example/'.uniqid(),
            'p256dh_key'      => 'p256dh',
            'auth_token'      => 'auth',
            'advance_minutes' => 15,
            'prayer_filters'  => ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha'],
        ], $attributes));
    }

    public function test_it_sends_a_reminder_the_chosen_number_of_minutes_before_a_prayer(): void
    {
        $this->timing();
        $this->subscription(['advance_minutes' => 15]);

        $sender    = $this->stubSender();
        $reminders = new PrayerReminders($sender);

        // Asr is 16:45, so a 15-minute reminder is owed at 16:30.
        $result = $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:30:10', 'UTC'));

        $this->assertSame(1, $result['due']);
        $this->assertSame(1, $result['sent']);
        $this->assertStringContainsString('15', $sender->sent[0]['body']);
        $this->assertStringContainsString('16:45', $sender->sent[0]['body']);
        $this->assertSame('prayer-asr', $sender->sent[0]['tag']);
    }

    public function test_thirty_minutes_before_is_honoured_as_its_own_moment(): void
    {
        $this->timing();
        $this->subscription(['advance_minutes' => 30]);

        $sender    = $this->stubSender();
        $reminders = new PrayerReminders($sender);

        // Nothing at the 15-minute mark…
        $this->assertSame(0, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:30:10', 'UTC'))['due']);

        // …and the reminder at 16:15, half an hour before Asr.
        $result = $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:15:10', 'UTC'));

        $this->assertSame(1, $result['due']);
        $this->assertStringContainsString('30', $sender->sent[0]['body']);
    }

    public function test_a_reminder_is_never_sent_twice(): void
    {
        $this->timing();
        $this->subscription(['advance_minutes' => 15]);

        $sender    = $this->stubSender();
        $reminders = new PrayerReminders($sender);

        $first  = $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:30:05', 'UTC'));
        $second = $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:30:50', 'UTC'));

        $this->assertSame(1, $first['due']);
        $this->assertSame(0, $second['due']);
        $this->assertCount(1, $sender->sent);
        $this->assertSame(1, DB::table('push_deliveries')->count());
    }

    public function test_a_reminder_is_not_resurrected_by_a_cron_that_did_not_run(): void
    {
        $this->timing();
        $this->subscription(['advance_minutes' => 15]);

        $reminders = new PrayerReminders($this->stubSender());

        // An hour late is not a reminder, it is a message about the past.
        $this->assertSame(0, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 17:30:00', 'UTC'))['due']);
    }

    public function test_it_never_fires_before_the_chosen_moment(): void
    {
        $this->timing();
        $this->subscription(['advance_minutes' => 15]);

        $reminders = new PrayerReminders($this->stubSender());

        $this->assertSame(0, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:29:00', 'UTC'))['due']);
    }

    public function test_a_prayer_the_reader_switched_off_is_skipped(): void
    {
        $this->timing();
        $this->subscription(['advance_minutes' => 15, 'prayer_filters' => ['fajr']]);

        $reminders = new PrayerReminders($this->stubSender());

        $this->assertSame(0, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:30:10', 'UTC'))['due']);
        $this->assertSame(1, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 04:15:10', 'UTC'))['due']);
    }

    public function test_a_friday_dhuhr_reminder_uses_the_jumuah_time(): void
    {
        // 2026-04-10 is a Friday.
        $this->timing()->update(['jumuah' => '13:30:00']);
        $this->subscription(['advance_minutes' => 15]);

        $sender    = $this->stubSender();
        $reminders = new PrayerReminders($sender);

        $this->assertSame(0, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 12:45:10', 'UTC'))['due']);

        $result = $reminders->dispatch(CarbonImmutable::parse('2026-04-10 13:15:10', 'UTC'));

        $this->assertSame(1, $result['due']);
        $this->assertStringContainsString('13:30', $sender->sent[0]['body']);
        $this->assertStringContainsString('Jumuah', $sender->sent[0]['body']);
    }

    public function test_zero_minutes_means_at_prayer_time(): void
    {
        $this->timing();
        $this->subscription(['advance_minutes' => 0]);

        $sender    = $this->stubSender();
        $reminders = new PrayerReminders($sender);

        $result = $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:45:10', 'UTC'));

        $this->assertSame(1, $result['due']);
        $this->assertStringNotContainsString('15', $sender->sent[0]['body']);
    }

    public function test_nothing_is_dispatched_without_a_vapid_key_pair(): void
    {
        config(['push.vapid.public_key' => null, 'push.vapid.private_key' => null]);

        $this->timing();
        $this->subscription();

        $reminders = new PrayerReminders($this->stubSender());

        $this->assertSame(0, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:30:10', 'UTC'))['due']);
    }

    public function test_two_browsers_with_different_advance_choices_each_get_their_own_moment(): void
    {
        $this->timing();
        $this->subscription(['endpoint' => 'https://push.example/a', 'advance_minutes' => 15]);
        $this->subscription(['endpoint' => 'https://push.example/b', 'advance_minutes' => 30]);

        $sender    = $this->stubSender();
        $reminders = new PrayerReminders($sender);

        $this->assertSame(1, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:15:10', 'UTC'))['due']);
        $this->assertSame(1, $reminders->dispatch(CarbonImmutable::parse('2026-04-10 16:30:10', 'UTC'))['due']);
        $this->assertCount(2, $sender->sent);
    }
}
