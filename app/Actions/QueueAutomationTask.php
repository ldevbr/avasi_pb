<?php

namespace App\Actions;

use App\Enums\AutomationTaskStatus;
use App\Jobs\SendAutomationTask;
use App\Models\AutomationTask;
use App\Support\AutomationTypes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * Records a task for the automation service and queues its delivery. The
 * answer comes back to `automations.callback` and is applied by the type's
 * handler.
 *
 * @see CompleteAutomationTask
 */
final class QueueAutomationTask
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(int $accountId, string $type, array $payload, ?Model $subject = null): AutomationTask
    {
        if (! in_array($type, AutomationTypes::all(), true)) {
            throw new InvalidArgumentException("Unknown automation type [{$type}].");
        }

        $task = new AutomationTask(['type' => $type, 'payload' => $payload, 'status' => AutomationTaskStatus::Pending]);
        $task->account_id = $accountId;

        if ($subject !== null) {
            $task->subject()->associate($subject);
        }

        $task->save();

        SendAutomationTask::dispatch($task->id)->afterCommit();

        return $task;
    }
}
