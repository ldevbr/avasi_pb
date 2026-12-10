<?php

namespace App\Actions;

use App\Models\Context;
use App\Models\ContextEntry;
use App\Models\ContextExclusion;
use Illuminate\Validation\ValidationException;

/**
 * Hides an inherited entry in a context (and its descendants), or shows it
 * again. Only entries of ancestors can be hidden.
 */
class SetEntryHidden
{
    public function handle(Context $context, ContextEntry $entry, bool $hidden): void
    {
        $ancestorIds = $context->chain()->modelKeys();
        array_pop($ancestorIds);

        if (! in_array($entry->context_id, $ancestorIds, true)) {
            throw ValidationException::withMessages(['entry' => __('contexts.validation.not_inherited')]);
        }

        if (! $hidden) {
            ContextExclusion::query()->where('context_id', $context->id)->where('context_entry_id', $entry->id)->delete();

            return;
        }

        $exclusion = ContextExclusion::query()->firstOrNew(['context_id' => $context->id, 'context_entry_id' => $entry->id]);
        $exclusion->account_id = $context->account_id;
        $exclusion->save();
    }
}
