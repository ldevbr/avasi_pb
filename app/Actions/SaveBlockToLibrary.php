<?php

namespace App\Actions;

use App\Models\PageVariant;
use App\Models\SavedBlock;
use App\Models\User;
use App\PageBuilder\DraftEditor;
use Illuminate\Validation\ValidationException;

/**
 * "Salvar como componente da conta": keeps a configured block to reuse on
 * any page of the account.
 */
class SaveBlockToLibrary
{
    public function __construct(private readonly DraftEditor $editor) {}

    public function handle(PageVariant $variant, string $blockId, string $name, ?User $actor = null): SavedBlock
    {
        $name = trim($name);

        if ($name === '' || mb_strlen($name) > 120) {
            throw ValidationException::withMessages(['name' => __('components.saved.name_required')]);
        }

        $blocks = $variant->workingBlocks();
        $block = $blocks[$this->editor->indexOf($blocks, $blockId)];

        $saved = new SavedBlock([
            'name' => $name,
            'component' => $block['component'],
            'block' => $block,
            'created_by' => $actor?->getKey(),
        ]);
        $saved->account_id = $variant->account_id;
        $saved->save();

        return $saved;
    }
}
