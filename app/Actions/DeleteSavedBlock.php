<?php

namespace App\Actions;

use App\Models\SavedBlock;

/**
 * Removes a block from the account's saved components. Pages that used it
 * keep their own copy.
 */
class DeleteSavedBlock
{
    public function handle(SavedBlock $savedBlock): void
    {
        $savedBlock->delete();
    }
}
