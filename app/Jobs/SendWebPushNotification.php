<?php

namespace App\Jobs;

use App\Models\PushSubscription;
use App\Services\WebPushSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use RuntimeException;
use Throwable;

use function Illuminate\Support\defer;

/**
 * Delivers one Web Push payload to ONE device (one job per subscription, so
 * a retry never re-sends to devices that already received it).
 *
 * - 404/410 from the push service ⇒ the subscription is gone: deleted, no
 *   retry.
 * - other failure (timeout, 5xx, 429) ⇒ retried up to $tries with backoff,
 *   then dropped (logged by the queue's failed jobs) — never forever.
 * - the subscription or its user no longer active ⇒ nothing is sent.
 *
 * The first attempt never waits for the queue: deliverAfterResponse() (used
 * by App\Notifications\Channels\WebPushChannel) runs it right after the
 * response is sent; only a temporary failure is queued for the retries.
 */
class SendWebPushNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [30, 120];

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(public readonly int $subscriptionId, public readonly array $payload)
    {
        $this->afterCommit();
    }

    /**
     * First attempt in the same process, after the response (or the
     * command/job) finishes — the same delivery as `notifications:test
     * --sync`, so a stopped or stale queue worker never holds a push and the
     * user's action is never slowed by the push service. Runs even when the
     * request ends in an error: the notification it describes is already
     * committed.
     *
     * @param  array<string, mixed>  $payload
     */
    public static function deliverAfterResponse(int $subscriptionId, array $payload): void
    {
        defer(function () use ($subscriptionId, $payload): void {
            $job = new self($subscriptionId, $payload);

            try {
                app()->call([$job, 'handle']);
            } catch (Throwable $exception) {
                report($exception);
                rescue(fn () => self::dispatch($subscriptionId, $payload)->delay(now()->addSeconds($job->backoff[0])), report: true);
            }
        }, always: true);
    }

    public function handle(WebPushSender $sender): void
    {
        $subscription = PushSubscription::query()->with('user:id,is_active')->find($this->subscriptionId);

        if ($subscription === null || ! $subscription->user?->is_active) {
            return;
        }

        $report = $sender->deliver($subscription, $this->payload);

        if (! $report->isSuccess() && ! $report->isSubscriptionExpired()) {
            throw new RuntimeException('Temporary Web Push delivery failure: '.$report->getReason());
        }
    }
}
