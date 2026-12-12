<?php

namespace App\Jobs;

use App\Actions\CompleteAutomationTask;
use App\Enums\AutomationTaskStatus;
use App\Models\AutomationTask;
use App\Services\AutomationClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\RequestException;
use Throwable;

/**
 * Hands a pending task to the automation service. Connection errors and
 * 5xx are retried; a refusal (4xx) fails the task at once.
 */
class SendAutomationTask implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $tries = 5;

    public function __construct(public readonly int $taskId) {}

    /**
     * @return list<int>
     */
    public function backoff(): array
    {
        return [10, 30, 60, 120];
    }

    public function handle(AutomationClient $client, CompleteAutomationTask $complete): void
    {
        $task = AutomationTask::withoutGlobalScope(AutomationTask::ACCOUNT_SCOPE)->find($this->taskId);

        if ($task === null || $task->status !== AutomationTaskStatus::Pending) {
            return;
        }

        try {
            $client->submit($task);
        } catch (RequestException $exception) {
            $status = $exception->response->status();

            if ($status >= 400 && $status < 500 && ! in_array($status, [408, 429], true)) {
                $complete->handle($task, AutomationTaskStatus::Failed, error: 'rejected');

                return;
            }

            throw $exception;
        }

        // The answer may already have arrived: only a pending task becomes "sent".
        AutomationTask::withoutGlobalScope(AutomationTask::ACCOUNT_SCOPE)
            ->whereKey($task->id)
            ->where('status', AutomationTaskStatus::Pending)
            ->update(['status' => AutomationTaskStatus::Sent, 'sent_at' => now()]);
    }

    public function failed(?Throwable $exception): void
    {
        $task = AutomationTask::withoutGlobalScope(AutomationTask::ACCOUNT_SCOPE)->find($this->taskId);

        if ($task !== null) {
            app(CompleteAutomationTask::class)->handle($task, AutomationTaskStatus::Failed, error: 'unreachable');
        }
    }
}
