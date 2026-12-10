<?php

namespace App\Actions;

use App\Models\Creative;

/**
 * "Remove": the creative goes to Discarded and is never brought back by a
 * new search. It can be restored by hand.
 */
class DiscardCreative
{
    public function handle(Creative $creative, ?string $reason = null): void
    {
        $creative->update([
            'discarded_at' => now(),
            'discard_reason' => filled($reason) ? mb_substr(trim($reason), 0, 255) : null,
            'is_reference' => false,
        ]);
    }

    public function restore(Creative $creative): void
    {
        $creative->update(['discarded_at' => null, 'discard_reason' => null]);
    }
}
