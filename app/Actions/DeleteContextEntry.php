<?php

namespace App\Actions;

use App\Models\ContextEntry;

/**
 * Deletes a row of a context table; descendants stop inheriting it.
 */
class DeleteContextEntry
{
    public function handle(ContextEntry $entry): void
    {
        $entry->delete();
    }
}
