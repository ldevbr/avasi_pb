<?php

namespace App\Actions;

use App\Models\Context;
use App\Models\Creative;
use Illuminate\Validation\ValidationException;

/**
 * Shows a creative in other contexts of the account besides the one where
 * it was catalogued.
 */
class LinkCreativeToContexts
{
    /**
     * @param  list<int|string>  $contextIds
     */
    public function handle(Creative $creative, array $contextIds): void
    {
        $ids = array_values(array_diff(array_unique(array_map('intval', $contextIds)), [$creative->context_id]));
        $valid = Context::withoutGlobalScope(Context::ACCOUNT_SCOPE)->where('account_id', $creative->account_id)->whereKey($ids)->pluck('id')->all();

        if (count($valid) !== count($ids)) {
            throw ValidationException::withMessages(['contexts' => __('contexts.validation.link')]);
        }

        $creative->linkedContexts()->sync($valid);
    }
}
