<?php

namespace App\Actions;

use App\Models\Page;
use Illuminate\Support\Facades\DB;

/**
 * Deletes a page with its variants and versions. When it was the home page,
 * the oldest remaining page takes over `/`.
 */
class DeletePage
{
    public function handle(Page $page): void
    {
        DB::transaction(function () use ($page): void {
            $wasHome = $page->is_home;
            $page->delete();

            if ($wasHome) {
                Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)
                    ->where('site_id', $page->site_id)
                    ->oldest('id')
                    ->first()
                    ?->update(['is_home' => true]);
            }
        });
    }
}
