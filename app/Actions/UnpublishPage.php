<?php

namespace App\Actions;

use App\Enums\PageVersionStatus;
use App\Models\Page;
use App\Models\PageVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Takes a page off the air: published versions go to the history and
 * pending schedules are cancelled. The draft stays.
 */
class UnpublishPage
{
    public function handle(Page $page, ?User $actor = null): Page
    {
        DB::transaction(function () use ($page): void {
            $variantIds = $page->variants()->pluck('id');

            PageVersion::withoutGlobalScope(PageVersion::ACCOUNT_SCOPE)
                ->whereIn('page_variant_id', $variantIds)
                ->where('status', PageVersionStatus::Published)
                ->update(['status' => PageVersionStatus::Archived]);

            PageVersion::withoutGlobalScope(PageVersion::ACCOUNT_SCOPE)
                ->whereIn('page_variant_id', $variantIds)
                ->where('status', PageVersionStatus::Scheduled)
                ->delete();
        });

        activity('page')->causedBy($actor)->performedOn($page)->event('unpublished')->log('unpublished');

        return $page;
    }
}
