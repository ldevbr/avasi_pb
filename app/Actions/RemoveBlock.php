<?php

namespace App\Actions;

use App\Models\PageVariant;
use App\Models\User;
use App\PageBuilder\DraftEditor;

/**
 * Removes a block from the draft.
 */
class RemoveBlock
{
    public function __construct(private readonly DraftEditor $editor) {}

    public function handle(PageVariant $variant, string $blockId, ?User $actor = null): void
    {
        $this->editor->change($variant, function (array $blocks) use ($blockId): array {
            array_splice($blocks, $this->editor->indexOf($blocks, $blockId), 1);

            return $blocks;
        }, $actor);
    }
}
