<?php

namespace App\Contracts;

use App\Models\AutomationTask;

/**
 * Applies the automation service's answer to one task type: stores the
 * result in the account's records (creatives, leads...) and tells who
 * asked. Runs with the task's account as the current account.
 */
interface AutomationHandler
{
    public function completed(AutomationTask $task): void;

    public function failed(AutomationTask $task): void;
}
