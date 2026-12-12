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

        $ads = is_array($task->result['ads'] ?? null) ? array_values(array_filter($task->result['ads'], is_array(...))) : [];
        $this->catalog->handle($search, array_map(fn (array $ad): array => $ad + [
            'image_url' => self::firstLink($ad, 'image_urls'),
            'video_url' => self::firstLink($ad, 'video_urls'),
        ], $ads));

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

    /**
     * The ad's first link in `image_urls` (for videos, the cover) or
     * `video_urls`.
     *
     * @param  array<string, mixed>  $ad
     */
    private static function firstLink(array $ad, string $key): ?string
    {
        $links = is_array($ad[$key] ?? null) ? array_values($ad[$key]) : [];

        return is_string($links[0] ?? null) ? $links[0] : null;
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
