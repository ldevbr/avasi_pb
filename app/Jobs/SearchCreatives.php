<?php

namespace App\Jobs;

use App\Actions\CatalogSearchResults;
use App\Contracts\CreativeLibrary;
use App\Contracts\QueuesCreativeSearches;
use App\Enums\CreativeSearchStatus;
use App\Models\Account;
use App\Models\CreativeSearch;
use App\Notifications\CreativeSearchCompleted;
use App\Support\CurrentAccount;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/**
 * Runs a creative search in the ad library provider, catalogues the new
 * results and notifies who asked. Runs in the search's account.
 */
class SearchCreatives implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $tries = 2;

    public int $timeout = 120;

    public function __construct(public readonly int $searchId) {}

    public function handle(CurrentAccount $currentAccount, CreativeLibrary $library, CatalogSearchResults $catalog): void
    {
        $search = CreativeSearch::withoutGlobalScope(CreativeSearch::ACCOUNT_SCOPE)->find($this->searchId);
        $account = $search !== null ? Account::find($search->account_id) : null;

        if ($search === null || $account === null || $search->status !== CreativeSearchStatus::Running) {
            return;
        }

        $currentAccount->set($account);

        if ($library instanceof QueuesCreativeSearches) {
            $library->request($search);

            return;
        }

        $results = $library->search($search->term, $search->country, $search->platform, $search->active_only);
        $catalog->handle($search, $results);

        $search->user?->notify(new CreativeSearchCompleted($search->id, $search->context_id, $search->term, $search->new_count, $search->known_count));
    }

    public function failed(?Throwable $exception): void
    {
        CreativeSearch::withoutGlobalScope(CreativeSearch::ACCOUNT_SCOPE)
            ->whereKey($this->searchId)
            ->update(['status' => CreativeSearchStatus::Failed, 'error' => mb_substr((string) $exception?->getMessage(), 0, 255), 'completed_at' => now()]);
    }
}
