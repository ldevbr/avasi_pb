<?php

namespace App\Actions;

use App\Models\Context;
use Illuminate\Validation\ValidationException;

/**
 * Deletes a context with its entries, creatives and links. A context with
 * children is refused: move or delete them first.
 */
class DeleteContext
{
    public function handle(Context $context): void
    {
        if ($context->children()->exists()) {
            throw ValidationException::withMessages(['context' => __('contexts.validation.has_children')]);
        }

        $context->delete();
    }
}
