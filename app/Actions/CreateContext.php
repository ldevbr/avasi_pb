<?php

namespace App\Actions;

use App\Enums\ContextType;
use App\Models\Context;
use Illuminate\Validation\ValidationException;

/**
 * Creates a context in the current account, at the root or under a parent.
 */
class CreateContext
{
    public function handle(string $name, ContextType $type, ?Context $parent = null): Context
    {
        $name = ContextRules::name($name);

        if ($parent !== null && $parent->chain()->count() >= Context::MAX_DEPTH) {
            throw ValidationException::withMessages(['parent_id' => __('contexts.validation.depth', ['max' => Context::MAX_DEPTH])]);
        }

        $context = new Context(['name' => $name, 'type' => $type, 'parent_id' => $parent?->id]);

        if ($parent !== null) {
            $context->account_id = $parent->account_id;
        }

        $context->save();

        return $context;
    }
}
