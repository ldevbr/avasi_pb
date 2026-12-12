<?php

namespace Tests\Concerns;

use App\Enums\CreativeSearchStatus;
use App\Enums\CreativeSearchType;
use App\Models\AutomationTask;
use App\Models\CreativeSearch;
use App\Models\User;

/**
 * A running creative search waiting for the automation service, with its
 * task already sent. Needs CreatesContexts.
 */
trait CreatesAutomationTasks
{
    /**
     * @return array{0: AutomationTask, 1: CreativeSearch, 2: User}
     */
    protected function searchTask(): array
    {
        [, $product] = $this->companyAndProduct();
        $user = User::factory()->create();

        $search = new CreativeSearch([
            'context_id' => $product->id,
            'user_id' => $user->id,
            'term' => 'curso de inglês',
            'search_type' => CreativeSearchType::Keyword,
            'country' => 'BR',
            'active_only' => true,
            'status' => CreativeSearchStatus::Running,
        ]);
        $search->account_id = $product->account_id;
        $search->save();

        $task = AutomationTask::factory()->sent()->create([
            'account_id' => $product->account_id,
            'subject_type' => $search->getMorphClass(),
            'subject_id' => $search->id,
        ]);

        return [$task, $search, $user];
    }
}
