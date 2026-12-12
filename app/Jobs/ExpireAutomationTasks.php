<?php

namespace App\Jobs;

use App\Actions\CompleteAutomationTask;
use App\Enums\AutomationTaskStatus;
use App\Models\AutomationTask;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Fails tasks the automation service never answered, so nothing waits
 * forever (a search stuck in "searching", for example).
 */
class ExpireAutomationTasks implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(CompleteAutomationTask $complete): void
    {
        $stale = AutomationTask::withoutGlobalScope(AutomationTask::ACCOUNT_SCOPE)
            ->whereIn('status', [AutomationTaskStatus::Pending, AutomationTaskStatus::Sent])
            ->where('created_at', '<', now()->subMinutes((int) config('services.automations.expire_after_minutes')))
            ->lazyById();

        foreach ($stale as $task) {
            $complete->handle($task, AutomationTaskStatus::Failed, error: 'expired');
        }
    }
}
