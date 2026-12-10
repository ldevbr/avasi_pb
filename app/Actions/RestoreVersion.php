<?php

namespace App\Actions;

use App\Models\PageVersion;
use App\Models\User;
use App\PageBuilder\DraftEditor;

/**
 * Brings the blocks of an older version back into the draft. Nothing goes on
 * the air until the draft is published.
 */
class RestoreVersion
{
    public function __construct(private readonly DraftEditor $editor) {}

    public function handle(PageVersion $version, ?User $actor = null): void
    {
        $blocks = $version->blocks ?? [];

        $this->editor->change($version->variant, fn (): array => $blocks, $actor);
    }
}
