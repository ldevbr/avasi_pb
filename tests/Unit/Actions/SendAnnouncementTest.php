<?php

namespace Tests\Unit\Actions;

use App\Actions\SendAnnouncement;
use App\Enums\AnnouncementAudience;
use App\Models\NotificationPreference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SendAnnouncementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recipients_are_deduplicated_and_active_only(): void
    {
        $sender = User::factory()->create();
        $roleR = Role::create(['name' => 'R']);
        $roleS = Role::create(['name' => 'S']);
        $a = User::factory()->create()->assignRole($roleR);
        User::factory()->inactive()->create()->assignRole($roleR);

        $send = app(SendAnnouncement::class);

        $byRole = $send->handle($sender, 'T', '<p>B</p>', AnnouncementAudience::Roles, [$roleR->id], ['database']);
        $this->assertSame(1, $byRole->recipients_count);
        $this->assertSame([$a->id], $byRole->recipients()->pluck('user_id')->all());

        $byId = $send->handle($sender, 'T', '<p>B</p>', AnnouncementAudience::Users, [$a->id, $a->id], ['database']);
        $this->assertSame(1, $byId->recipients_count);

        $empty = $send->handle($sender, 'T', '<p>B</p>', AnnouncementAudience::Roles, [$roleS->id], ['database']);
        $this->assertSame(0, $empty->recipients_count);
    }

    public function test_channels_intersect_with_user_preferences(): void
    {
        $user = User::factory()->create();
        NotificationPreference::create(['user_id' => $user->id, 'type' => 'announcement', 'channel' => 'mail', 'enabled' => false]);

        app(SendAnnouncement::class)->handle(User::factory()->create(), 'T', '<p>B</p>', AnnouncementAudience::Users, [$user->id], ['database', 'mail']);

        $this->assertCount(0, app('mailer')->getSymfonyTransport()->messages());
        $this->assertSame(1, $user->notifications()->count());
    }

    public function test_announcement_email_is_sent(): void
    {
        $user = User::factory()->create();

        app(SendAnnouncement::class)->handle(User::factory()->create(), 'Hello all', '<p>B</p>', AnnouncementAudience::Users, [$user->id], ['mail']);

        $messages = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);
        $this->assertSame('Hello all', $messages->first()->getOriginalMessage()->getSubject());
    }
}
