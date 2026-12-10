<?php

namespace App\Actions;

use App\Models\Page;
use Illuminate\Support\Facades\DB;

/**
 * Makes `$page` the one served at `/`; its own path then redirects there.
 */
class SetHomePage
{
    public function handle(Page $page): Page
    {
        DB::transaction(function () use ($page): void {
            Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)
                ->where('site_id', $page->site_id)
                ->where('is_home', true)
                ->whereKeyNot($page->getKey())
                ->get()
                ->each(fn (Page $previous): bool => $previous->update(['is_home' => false]));

            $page->update(['is_home' => true]);
        });

        return $page;
    }
}
