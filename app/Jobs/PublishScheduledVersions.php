<?php

namespace App\Jobs;

use App\Enums\PageVersionStatus;
use App\Models\PageVersion;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

/**
 * Scheduled every minute: publishes the scheduled versions whose time has
 * come, across all accounts. When the draft still equals the published
 * snapshot it is dropped, so the page shows no pending changes.
 */
class PublishScheduledVersions implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(): void
    {
        PageVersion::withoutGlobalScope(PageVersion::ACCOUNT_SCOPE)
            ->where('status', PageVersionStatus::Scheduled)
            ->where('scheduled_for', '<=', now())
            ->lazyById()
            ->each(function (PageVersion $version): void {
                DB::transaction(function () use ($version): void {
                    $siblings = PageVersion::withoutGlobalScope(PageVersion::ACCOUNT_SCOPE)
                        ->where('page_variant_id', $version->page_variant_id);

                    (clone $siblings)->where('status', PageVersionStatus::Published)->update(['status' => PageVersionStatus::Archived]);

                    $draft = (clone $siblings)->where('status', PageVersionStatus::Draft)->first();

                    if ($draft !== null && $draft->blocks == $version->blocks) {
                        $draft->delete();
                    }

                    $version->update(['status' => PageVersionStatus::Published, 'published_at' => now()]);
                });
            });
    }
}
