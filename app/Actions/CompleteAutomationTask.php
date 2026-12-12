<?php

namespace App\Actions;

use App\Enums\AutomationTaskStatus;
use App\Models\Account;
use App\Models\AutomationTask;
use App\Support\AutomationTypes;
use App\Support\CurrentAccount;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Applies the final answer of a task once: stores it and lets the type's
 * handler put the result in the account's records, in the task's account.
 * A repeated answer (callback retried, task already expired) is ignored.
 * If the handler fails nothing is stored, so the service can retry.
 */
final class CompleteAutomationTask
{
    public function __construct(private readonly CurrentAccount $currentAccount) {}

    /**
     * @param  array<string, mixed>|null  $result
     * @return bool whether this call applied the answer
     */
    public function handle(AutomationTask $task, AutomationTaskStatus $status, ?array $result = null, ?string $error = null): bool
    {
        if (! $status->isFinal()) {
            throw new InvalidArgumentException('Only completed or failed answers finish a task.');
        }

        return DB::transaction(function () use ($task, $status, $result, $error): bool {
            $locked = AutomationTask::withoutGlobalScope(AutomationTask::ACCOUNT_SCOPE)->lockForUpdate()->find($task->getKey());
            $account = $locked === null ? null : Account::find($locked->account_id);

            if ($locked === null || $account === null || $locked->status->isFinal()) {
                return false;
            }

            $locked->update([
                'status' => $status,
                'result' => $status === AutomationTaskStatus::Completed ? $result : null,
                'error' => $error === null ? null : mb_substr($error, 0, 1000),
                'completed_at' => now(),
            ]);

            $this->currentAccount->set($account);
            $handler = AutomationTypes::handler($locked->type);
            $status === AutomationTaskStatus::Completed ? $handler->completed($locked) : $handler->failed($locked);

            return true;
        });
    }
}
