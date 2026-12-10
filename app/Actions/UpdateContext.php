<?php

namespace App\Actions;

use App\Enums\ContextType;
use App\Models\Context;
use Illuminate\Validation\ValidationException;

/**
 * Renames a context, changes its type or moves it under another parent
 * (never under itself or one of its descendants).
 */
class UpdateContext
{
    public function handle(Context $context, string $name, ContextType $type, ?int $parentId): Context
    {
        $name = ContextRules::name($name);

        if ($parentId !== null && $parentId !== $context->parent_id) {
            if ($parentId === $context->id || in_array($parentId, $context->descendantIds(), true)) {
                throw ValidationException::withMessages(['parent_id' => __('contexts.validation.cycle')]);
            }

            $parent = Context::query()->findOrFail($parentId);
            $subtreeDepth = $this->subtreeDepth($context);

            if ($parent->chain()->count() + $subtreeDepth > Context::MAX_DEPTH) {
                throw ValidationException::withMessages(['parent_id' => __('contexts.validation.depth', ['max' => Context::MAX_DEPTH])]);
            }
        }

        $context->update(['name' => $name, 'type' => $type, 'parent_id' => $parentId]);

        return $context;
    }

    /**
     * Levels from `$context` (1) down to its deepest descendant.
     */
    private function subtreeDepth(Context $context): int
    {
        $depth = 1;
        $level = [$context->id];

        while ($level !== [] && $depth <= Context::MAX_DEPTH) {
            $level = Context::query()->whereIn('parent_id', $level)->pluck('id')->all();

            if ($level !== []) {
                $depth++;
            }
        }

        return $depth;
    }
}
