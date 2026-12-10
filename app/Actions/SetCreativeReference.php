<?php

namespace App\Actions;

use App\Models\Creative;

/**
 * Marks a creative as a reference for AI (or unmarks it). Discarded
 * creatives cannot be references.
 */
class SetCreativeReference
{
    public function handle(Creative $creative, bool $isReference): void
    {
        $creative->update(['is_reference' => $isReference && ! $creative->isDiscarded()]);
    }
}
