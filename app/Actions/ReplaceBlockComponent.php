<?php

namespace App\Actions;

use App\Models\PageVariant;
use App\Models\User;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\DraftEditor;

/**
 * "Trocar layout": swaps a block's component, keeping the content of the
 * fields, elements and color slots both components share.
 */
class ReplaceBlockComponent
{
    public function __construct(
        private readonly DraftEditor $editor,
        private readonly ComponentRegistry $registry,
    ) {}

    /**
     * @return array<string, mixed> the new block
     */
    public function handle(PageVariant $variant, string $blockId, string $componentKey, ?User $actor = null): array
    {
        $component = $this->registry->get($componentKey);

        $site = $variant->page->site;

        return $this->editor->change($variant, function (array $blocks, mixed &$result) use ($blockId, $component, $site): array {
            $index = $this->editor->indexOf($blocks, $blockId);
            $old = $blocks[$index];
            $oldComponent = $this->registry->find((string) ($old['component'] ?? ''));
            $new = BlockData::create($component, $site);

            foreach ($component->fields as $name => $field) {
                if (($oldComponent?->fields[$name]['type'] ?? null) === $field['type'] && array_key_exists($name, $old['data'] ?? [])) {
                    $new['data'][$name] = $old['data'][$name];
                }
            }

            $result = BlockData::normalize($component, [
                ...$new,
                'id' => $old['id'],
                'hidden' => $old['hidden'] ?? false,
                'visibility' => $old['visibility'] ?? $new['visibility'],
                'spacing' => $old['spacing'] ?? $new['spacing'],
                'elements' => array_intersect_key($old['elements'] ?? [], $component->elements) + $new['elements'],
                'colors' => array_intersect_key($old['colors'] ?? [], $component->colors),
            ]);

            $blocks[$index] = $result;

            return $blocks;
        }, $actor);
    }
}
