<?php

namespace Tests\Feature;

use App\Models\PushSubscription;
use App\Models\User;
use App\Services\WebPushSender;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Foundation\Testing\WithConsoleEvents;
use Minishlink\WebPush\MessageSentReport;
use Mockery;
use Tests\TestCase;

class SendTestNotificationCommandTest extends TestCase
{
    use LazilyRefreshDatabase;
    use WithConsoleEvents;

    public function test_it_fails_for_an_unknown_email(): void
    {
        $this->artisan('notifications:test', ['email' => 'ninguem@example.com'])->assertFailed();
    }

    public function test_sync_delivers_to_the_bell_and_every_device(): void
    {
        config(['services.webpush.public_key' => 'public', 'services.webpush.private_key' => 'private']);
        $user = User::factory()->create();
        $device = PushSubscription::factory()->for($user)->create();

        $sender = Mockery::mock(WebPushSender::class)->makePartial();
        $sender->shouldReceive('send')->once()->andReturn(new MessageSentReport(new Request('POST', 'https://push.example'), new Response(201), true, 'Created'));
        $this->app->instance(WebPushSender::class, $sender);

        $this->artisan('notifications:test', ['email' => $user->email, '--sync' => true])
            ->expectsOutputToContain(__('notifications.commands.delivered', ['id' => $device->id, 'status' => 201]))
            ->assertSuccessful();

        $this->assertSame('test_notification', $user->notifications()->sole()->data['event']);
        $this->assertNotNull($device->fresh()->last_used_at);
    }
}
