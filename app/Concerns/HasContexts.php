<?php

namespace App\Concerns;

use App\Models\Context;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * For entities that contexts can be linked to (sites, pages, variants,
 * forms). Several linked contexts are combined by `ResolveContext`.
 */
trait HasContexts
{
    /**
     * @return MorphToMany<Context, $this>
     */
    public function contexts(): MorphToMany
    {
        return $this->morphToMany(Context::class, 'contextable')->withTimestamps()->orderBy('contexts.name');
    }
}
