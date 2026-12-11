<?php

namespace App\Services\Automations;

use App\Actions\CatalogSearchResults;
use App\Contracts\AutomationHandler;
use App\Enums\CreativeSearchStatus;
use App\Models\AutomationTask;
use App\Models\CreativeSearch;
use App\Notifications\CreativeSearchCompleted;

/**
 * Answer of `ads_library.search`: the ads found are catalogued in the
 * search's context (known and discarded ones are only counted) and the
 * person who searched is notified. A failure marks the search as failed
 * with the reason code.
 */
final class AdsLibrarySearchHandler implements AutomationHandler
{
    /**
     * Reasons the creatives screen knows how to explain.
     *
     * @var list<string>
     */
    public const array ERRORS = ['blocked', 'timeout', 'rejected', 'unreachable', 'expired'];

    public function __construct(private readonly CatalogSearchResults $catalog) {}

    public function completed(AutomationTask $task): void
    {
        $search = $this->runningSearch($task);

        if ($search === null) {
            return;
        }

        $ads = $task->result['ads'] ?? [];
        $this->catalog->handle($search, is_array($ads) ? array_values(array_filter($ads, is_array(...))) : []);

        $search->user?->notify(new CreativeSearchCompleted($search->id, $search->context_id, $search->term, $search->new_count, $search->known_count));
    }

    public function failed(AutomationTask $task): void
    {
        $this->runningSearch($task)?->update([
            'status' => CreativeSearchStatus::Failed,
            'error' => in_array($task->error, self::ERRORS, true) ? $task->error : 'failed',
            'completed_at' => now(),
        ]);
    }

    private function runningSearch(AutomationTask $task): ?CreativeSearch
    {
        if ($task->subject_type !== (new CreativeSearch)->getMorphClass()) {
            return null;
        }

        return CreativeSearch::withoutGlobalScope(CreativeSearch::ACCOUNT_SCOPE)
            ->where('account_id', $task->account_id)
            ->where('status', CreativeSearchStatus::Running)
            ->find($task->subject_id);
    }
}
