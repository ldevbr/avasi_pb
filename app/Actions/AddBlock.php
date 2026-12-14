<?php

namespace App\Actions;

use App\Models\PageVariant;
use App\Models\SavedBlock;
use App\Models\User;
use App\PageBuilder\BlockData;
use App\PageBuilder\DraftEditor;
use Illuminate\Support\Str;

/**
 * Inserts a component (or a block saved by the account) into the draft,
 * after `$afterBlockId` or at the end.
 */
class AddBlock
{
    public function __construct(private readonly DraftEditor $editor) {}

    /**
     * @return array<string, mixed> the new block
     */
    public function handle(PageVariant $variant, string $componentKey, ?string $afterBlockId = null, ?SavedBlock $saved = null, ?User $actor = null): array
    {
        $component = $this->editor->component($saved !== null ? $saved->component : $componentKey);

        $block = $saved !== null
            ? BlockData::normalize($component, [...$saved->block, 'id' => (string) Str::uuid()])
            : BlockData::create($component, $variant->page->site);

        $this->editor->change($variant, function (array $blocks) use ($block, $afterBlockId): array {
            $position = $afterBlockId === null ? count($blocks) : $this->editor->indexOf($blocks, $afterBlockId) + 1;
            array_splice($blocks, $position, 0, [$block]);

            return $blocks;
        }, $actor);

        return $block;
    }
}
