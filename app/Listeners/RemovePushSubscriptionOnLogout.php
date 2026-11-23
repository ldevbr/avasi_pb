<?php

namespace App\Listeners;

use App\Http\Controllers\PushSubscriptionController;
use App\Models\PushSubscription;
use Illuminate\Auth\Events\Logout;

/**
 * Logout from a device removes THAT device's Web Push subscription (the one
 * registered in this session), so whoever uses the same browser next never
 * receives the previous user's notifications. Other devices of the user are
 * untouched.
 */
class RemovePushSubscriptionOnLogout
{
    public function handle(Logout $event): void
    {
        $hash = session()->pull(PushSubscriptionController::SESSION_KEY);

        if ($hash === null || $event->user === null) {
            return;
        }

        PushSubscription::query()->where('user_id', $event->user->getAuthIdentifier())->where('endpoint_hash', $hash)->delete();
    }
}
