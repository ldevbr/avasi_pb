<?php

namespace App\Actions;

use App\Concerns\HasContexts;
use App\Models\Context;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

/**
 * Sets the contexts linked to a site, page, variant or form. Contexts
 * must belong to the entity's account.
 */
class LinkContexts
{
    /**
     * @param  Model&object{contexts: mixed}  $entity
     * @param  list<int|string>  $contextIds
     */
    public function handle(Model $entity, array $contextIds): void
    {
        if (! in_array(HasContexts::class, class_uses_recursive($entity), true)) {
            throw new InvalidArgumentException(sprintf('[%s] cannot have contexts.', $entity::class));
        }

        $ids = array_values(array_unique(array_map('intval', $contextIds)));
        $valid = Context::withoutGlobalScope(Context::ACCOUNT_SCOPE)
            ->where('account_id', $entity->getAttribute('account_id'))
            ->whereKey($ids)
            ->pluck('id')
            ->all();

        if (count($valid) !== count($ids)) {
            throw ValidationException::withMessages(['contexts' => __('contexts.validation.link')]);
        }

        $entity->contexts()->sync($valid);
    }
}
