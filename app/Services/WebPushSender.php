<?php

namespace App\Services;

use App\Models\PushSubscription;
use Minishlink\WebPush\MessageSentReport;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

/**
 * Thin wrapper over minishlink/web-push (VAPID from config/services.php):
 * delivers one payload to one device. deliver() also applies the device
 * cleanup (404/410 ⇒ subscription deleted; success ⇒ last_used_at) — shared
 * by App\Jobs\SendWebPushNotification and `notifications:test --sync`.
 */
class WebPushSender
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function deliver(PushSubscription $subscription, array $payload): MessageSentReport
    {
        $report = $this->send($subscription, $payload);

        if ($report->isSubscriptionExpired()) {
            $subscription->delete();
        } elseif ($report->isSuccess()) {
            $subscription->forceFill(['last_used_at' => now()])->save();
        }

        return $report;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function send(PushSubscription $subscription, array $payload): MessageSentReport
    {
        $webPush = new WebPush([
            'VAPID' => [
                'subject' => config('services.webpush.subject'),
                'publicKey' => config('services.webpush.public_key'),
                'privateKey' => config('services.webpush.private_key'),
            ],
        ], ['TTL' => config('services.webpush.ttl'), 'urgency' => 'normal', 'topic' => substr(preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($payload['tag'] ?? '')), 0, 32) ?: null]);

        return $webPush->sendOneNotification(
            new Subscription($subscription->endpoint, $subscription->public_key, $subscription->auth_token, $subscription->content_encoding),
            json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
        );
    }
}
