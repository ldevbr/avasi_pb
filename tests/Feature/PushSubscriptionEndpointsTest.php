<?php

namespace Tests\Feature;

use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PushSubscriptionEndpointsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_subscription_always_belongs_to_the_authenticated_user(): void
    {
        config(['services.webpush.public_key' => 'public', 'services.webpush.private_key' => 'private']);
        $user = User::factory()->create();
        $victim = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('push-subscriptions.store'), [
                'endpoint' => 'https://fcm.googleapis.com/fcm/send/device-a',
                'keys' => ['p256dh' => 'BNcRdre-p256dh', 'auth' => 'tBHItJI5'],
                'user_id' => $victim->id,
            ])
            ->assertOk()
            ->assertJson(['configured' => true, 'active' => true, 'devices' => 1]);

        $this->assertSame($user->id, PushSubscription::query()->sole()->user_id);
        $this->postJson(route('push-subscriptions.store'), [])->assertUnprocessable();
    }
}
