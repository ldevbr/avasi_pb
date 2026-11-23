<?php

namespace App\Console\Commands;

use App\Models\PushSubscription;
use App\Models\User;
use App\Notifications\Channels\WebPushChannel;
use App\Notifications\TestNotification;
use App\Services\WebPushSender;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use Throwable;

/**
 * Forces a test notification to one user through the real channels (bell +
 * Web Push) and prints what is needed to diagnose a push that does not
 * arrive: VAPID, queue, the user's opted-in devices and — with --sync — the
 * push service's answer per device. Endpoints are never printed in full.
 */
#[Signature('notifications:test
    {email : E-mail of the user who receives the notification}
    {--sync : Send the push now and show the push service answer of each device}')]
#[Description('Send a test notification (bell + push) to a user and show the push diagnosis')]
class SendTestNotification extends Command
{
    public function handle(WebPushSender $sender): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error(__('notifications.commands.user_not_found', ['email' => $this->argument('email')]));

            return self::FAILURE;
        }

        $devices = $user->pushSubscriptions()->orderBy('id')->get();

        $this->components->twoColumnDetail(__('notifications.commands.user'), "{$user->name} (#{$user->id})".($user->is_active ? '' : ' — '.__('notifications.commands.inactive')));
        $this->components->twoColumnDetail(__('notifications.commands.vapid'), WebPushChannel::isConfigured() ? __('notifications.commands.vapid_ok') : '<fg=red>'.__('notifications.commands.vapid_missing').'</>');
        $this->components->twoColumnDetail('APP_URL', (string) config('app.url').(str_starts_with((string) config('app.url'), 'https://') ? '' : ' <fg=yellow>('.__('notifications.commands.needs_https').')</>'));
        $this->components->twoColumnDetail(__('notifications.commands.queue'), (string) config('queue.default'));
        $this->components->twoColumnDetail(__('notifications.commands.devices'), (string) $devices->count());

        if ($devices->isNotEmpty()) {
            $this->table(
                ['#', __('notifications.commands.device'), __('notifications.commands.service'), __('notifications.commands.subscribed_at'), __('notifications.commands.last_push')],
                $devices->map(fn (PushSubscription $device): array => [
                    $device->id,
                    $device->device_label ?? '—',
                    parse_url($device->endpoint, PHP_URL_HOST),
                    $device->created_at?->format('d/m/Y H:i'),
                    $device->last_used_at?->format('d/m/Y H:i') ?? __('notifications.commands.never'),
                ])->all(),
            );
        }

        $notification = new TestNotification(now()->format('Y-m-d H:i:s'));

        if (! $this->option('sync')) {
            $user->notify($notification);

            $this->info(__('notifications.commands.sent_to_bell'));
            $this->line(WebPushChannel::shouldDeliverTo($user)
                ? __('notifications.commands.push_after_command', ['count' => $devices->count()])
                : $this->reasonWithoutPush($user, $devices->count()));

            return self::SUCCESS;
        }

        Notification::sendNow($user, $notification, ['database']);
        $this->info(__('notifications.commands.sent_to_bell'));

        if (! WebPushChannel::shouldDeliverTo($user)) {
            $this->warn($this->reasonWithoutPush($user, $devices->count()));

            return self::SUCCESS;
        }

        $payload = $notification->toWebPush($user)->toArray();

        foreach ($devices as $device) {
            try {
                $report = $sender->deliver($device, $payload);
                $status = $report->getResponse()?->getStatusCode();

                match (true) {
                    $report->isSuccess() => $this->info(__('notifications.commands.delivered', ['id' => $device->id, 'status' => $status])),
                    $report->isSubscriptionExpired() => $this->warn(__('notifications.commands.expired', ['id' => $device->id, 'status' => $status])),
                    default => $this->error(__('notifications.commands.failed', ['id' => $device->id, 'status' => $status ?? '—', 'reason' => $report->getReason()])),
                };
            } catch (Throwable $exception) {
                $this->error(__('notifications.commands.error', ['id' => $device->id, 'message' => $exception->getMessage()]));
            }
        }

        return self::SUCCESS;
    }

    private function reasonWithoutPush(User $user, int $devices): string
    {
        return match (true) {
            ! WebPushChannel::isConfigured() => __('notifications.commands.reason.vapid'),
            ! $user->is_active => __('notifications.commands.reason.inactive'),
            $devices === 0 => __('notifications.commands.reason.no_device'),
            default => __('notifications.commands.reason.default'),
        };
    }
}
