<?php

namespace App\Actions;

use App\Models\PageVariant;
use App\Models\User;
use App\PageBuilder\DraftEditor;

/**
 * Moves a block one position up (-1) or down (+1). At the edges nothing
 * changes.
 */
class MoveBlock
{
    public function __construct(private readonly DraftEditor $editor) {}

    public function handle(PageVariant $variant, string $blockId, int $direction, ?User $actor = null): void
    {
        $this->editor->change($variant, function (array $blocks) use ($blockId, $direction): array {
            $from = $this->editor->indexOf($blocks, $blockId);
            $to = $from + ($direction < 0 ? -1 : 1);

            if ($to >= 0 && $to < count($blocks)) {
                [$blocks[$from], $blocks[$to]] = [$blocks[$to], $blocks[$from]];
            }

            return $blocks;
        }, $actor);
    }
}
