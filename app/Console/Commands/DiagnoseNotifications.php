<?php

namespace App\Console\Commands;

use App\Jobs\SendWebPushNotification;
use App\Models\PushSubscription;
use App\Models\User;
use App\Notifications\Channels\WebPushChannel;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Throwable;

/**
 * Read-only diagnosis of why a real notification did not reach a user's
 * device. Shows the user's last bell notifications next to the last push each
 * device received, the retries waiting in the queue and the failed Web Push
 * jobs, with a verdict. Sends nothing; endpoints are never printed.
 */
#[Signature('notifications:diagnose
    {email : E-mail of the user who should have received it}
    {--days=3 : How many days to look back}')]
#[Description('Show whether real notifications reached the bell and the device of a user (sends nothing)')]
class DiagnoseNotifications extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error(__('notifications.commands.user_not_found', ['email' => $this->argument('email')]));

            return self::FAILURE;
        }

        $since = now()->subDays(max(1, (int) $this->option('days')));
        $devices = $user->pushSubscriptions()->orderBy('id')->get();
        $notifications = $user->notifications()->where('created_at', '>=', $since)->latest()->limit(10)->get();
        $failed = $this->failedPushJobs($since);
        $waiting = $this->waitingJobs();

        $this->components->twoColumnDetail(__('notifications.commands.user'), "{$user->name} (#{$user->id})".($user->is_active ? '' : ' — '.__('notifications.commands.inactive')));
        $this->components->twoColumnDetail(__('notifications.commands.vapid'), WebPushChannel::isConfigured() ? __('notifications.commands.vapid_ok') : '<fg=red>'.__('notifications.commands.vapid_missing').'</>');
        $this->components->twoColumnDetail(__('notifications.commands.queue'), (string) config('queue.default'));
        $this->components->twoColumnDetail(__('notifications.commands.waiting'), $waiting === null ? '—' : (string) $waiting);
        $this->components->twoColumnDetail(__('notifications.commands.failed_jobs'), (string) $failed->count());

        $this->newLine();
        $this->line('<options=bold>'.__('notifications.commands.user_devices').'</>');
        $devices->isEmpty()
            ? $this->warn(__('notifications.commands.no_devices'))
            : $this->table(['#', __('notifications.commands.device'), __('notifications.commands.service'), __('notifications.commands.subscribed_at'), __('notifications.commands.last_push')], $devices->map(fn (PushSubscription $device): array => [
                $device->id,
                $device->device_label ?? '—',
                parse_url($device->endpoint, PHP_URL_HOST),
                $device->created_at?->format('Y-m-d H:i'),
                $device->last_used_at?->format('Y-m-d H:i:s') ?? __('notifications.commands.never'),
            ])->all());

        $this->line('<options=bold>'.__('notifications.commands.last_bell').'</>');
        $notifications->isEmpty()
            ? $this->warn(__('notifications.commands.no_bell'))
            : $this->table([__('notifications.commands.when'), __('notifications.commands.title'), __('notifications.commands.read')], $notifications->map(fn ($notification): array => [
                $notification->created_at->format('Y-m-d H:i:s'),
                Str::limit((string) ($notification->data['title'] ?? '—'), 60),
                $notification->read_at ? __('common.yes') : __('common.no'),
            ])->all());

        if ($failed->isNotEmpty()) {
            $this->line('<options=bold>'.__('notifications.commands.failed_jobs').'</>');
            $this->table([__('notifications.commands.when'), __('notifications.commands.error_label')], $failed->take(5)->map(fn (object $job): array => [
                $job->failed_at,
                Str::limit(Str::before((string) $job->exception, "\n"), 110),
            ])->all());
        }

        $this->newLine();
        $this->verdict($user, $devices->max('last_used_at'), $notifications->first()?->created_at, $failed->count(), $waiting);

        return self::SUCCESS;
    }

    private function verdict(User $user, mixed $lastPush, mixed $lastBell, int $failed, ?int $waiting): void
    {
        $lastPush = $lastPush === null ? null : Carbon::parse($lastPush);

        match (true) {
            ! WebPushChannel::isConfigured() => $this->error(__('notifications.commands.verdict.vapid')),
            ! $user->is_active => $this->error(__('notifications.commands.verdict.inactive')),
            $user->pushSubscriptions()->doesntExist() => $this->warn(__('notifications.commands.verdict.no_device')),
            $lastBell === null => $this->warn(__('notifications.commands.verdict.no_bell')),
            $lastPush !== null && $lastPush->gte($lastBell) => $this->info(__('notifications.commands.verdict.ok')),
            default => $this->error(__('notifications.commands.verdict.rejected', ['email' => $user->email]).(($waiting ?? 0) > 0 || $failed > 0 ? ' '.__('notifications.commands.verdict.queue_stuck') : '')),
        };
    }

    /**
     * Failed Web Push jobs of the period.
     *
     * @return Collection<int, object>
     */
    private function failedPushJobs(\DateTimeInterface $since): Collection
    {
        try {
            return DB::table(config('queue.failed.table', 'failed_jobs'))
                ->where('failed_at', '>=', $since)
                ->where('payload', 'like', '%'.class_basename(SendWebPushNotification::class).'%')
                ->latest('failed_at')
                ->get(['failed_at', 'exception']);
        } catch (Throwable) {
            return collect();
        }
    }

    private function waitingJobs(): ?int
    {
        try {
            return Queue::size('default');
        } catch (Throwable) {
            return null;
        }
    }
}
