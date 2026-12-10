<?php

namespace App\Actions;

use App\Models\PageVariant;
use App\Models\User;
use App\PageBuilder\BlockData;
use App\PageBuilder\DraftEditor;

/**
 * Changes the content, elements, colors, spacing or visibility of a block
 * in the draft. The result is validated against the component schema.
 */
class UpdateBlock
{
    /**
     * Keys merged into the block (partial updates).
     *
     * @var list<string>
     */
    private const array MERGED = ['data', 'elements', 'colors', 'visibility'];

    /**
     * Keys replaced as a whole.
     *
     * @var list<string>
     */
    private const array REPLACED = ['spacing', 'hidden', 'anchor'];

    public function __construct(private readonly DraftEditor $editor) {}

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed> the updated block
     */
    public function handle(PageVariant $variant, string $blockId, array $changes, ?User $actor = null): array
    {
        $site = $variant->page->site;

        return $this->editor->change($variant, function (array $blocks, mixed &$result) use ($blockId, $changes, $site): array {
            $index = $this->editor->indexOf($blocks, $blockId);
            $block = $blocks[$index];

            foreach (self::MERGED as $key) {
                if (array_key_exists($key, $changes) && is_array($changes[$key])) {
                    $block[$key] = array_replace(is_array($block[$key] ?? null) ? $block[$key] : [], $changes[$key]);
                }
            }

            foreach (self::REPLACED as $key) {
                if (array_key_exists($key, $changes)) {
                    $block[$key] = $changes[$key];
                }
            }

            $result = BlockData::validate($this->editor->component($block['component']), $block, $site);
            $blocks[$index] = $result;

            return $blocks;
        }, $actor);
    }
}
