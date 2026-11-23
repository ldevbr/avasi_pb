<?php

namespace Tests\Unit\Notifications;

use App\Models\NotificationPreference;
use App\Models\PushSubscription;
use App\Models\User;
use App\Notifications\AppNotification;
use App\Notifications\Channels\WebPushChannel;
use App\Notifications\TestNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AppNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_via_respects_preferences_and_allowed_channels(): void
    {
        $user = User::factory()->create();
        PushSubscription::factory()->for($user)->create();
        NotificationPreference::create(['user_id' => $user->id, 'type' => 'system.test', 'channel' => 'mail', 'enabled' => false]);

        $this->assertEqualsCanonicalizing(['database', WebPushChannel::class], (new TestNotification('now'))->via($user));

        $restricted = new class('now') extends AppNotification
        {
            public function __construct(public string $sentAt) {}

            public static function type(): string
            {
                return 'system.test';
            }

            public function allowedChannels(): array
            {
                return ['database'];
            }

            public function toDatabase(object $notifiable): array
            {
                return [];
            }
        };

        $this->assertSame(['database'], $restricted->via($user));
    }

    public function test_webpush_skipped_without_subscription(): void
    {
        $user = User::factory()->create();

        $this->assertNotContains('webpush', $user->notificationChannelsFor('system.test'));
        $this->assertNotContains(WebPushChannel::class, (new TestNotification('now'))->via($user));

        PushSubscription::factory()->for($user)->create();

        $this->assertContains('webpush', $user->notificationChannelsFor('system.test'));
    }
}
