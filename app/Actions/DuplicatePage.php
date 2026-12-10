<?php

namespace App\Actions;

use App\Models\Page;
use App\Models\User;

/**
 * Copies a page (current content of variant A) to `{path}-2`, `{path}-3`...
 */
class DuplicatePage
{
    public function __construct(private readonly CreatePage $createPage) {}

    public function handle(Page $page, ?User $actor = null): Page
    {
        $site = $page->site;
        $suffix = 2;

        while (CreatePage::pathError($site, "{$page->path}-{$suffix}") !== null) {
            $suffix++;
        }

        return $this->createPage->handle(
            $site,
            "{$page->path}-{$suffix}",
            $page->title.' '.__('pages.copy_suffix'),
            $page,
            $actor,
        );
    }
}
