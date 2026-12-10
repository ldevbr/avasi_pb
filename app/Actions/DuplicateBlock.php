<?php

namespace App\Actions;

use App\Models\PageVariant;
use App\Models\User;
use App\PageBuilder\DraftEditor;
use Illuminate\Support\Str;

/**
 * Copies a block right below the original.
 */
class DuplicateBlock
{
    public function __construct(private readonly DraftEditor $editor) {}

    /**
     * @return array<string, mixed>
     */
    public function handle(PageVariant $variant, string $blockId, ?User $actor = null): array
    {
        return $this->editor->change($variant, function (array $blocks, mixed &$result) use ($blockId): array {
            $index = $this->editor->indexOf($blocks, $blockId);
            $result = [...$blocks[$index], 'id' => (string) Str::uuid()];
            array_splice($blocks, $index + 1, 0, [$result]);

            return $blocks;
        }, $actor);
    }
}
