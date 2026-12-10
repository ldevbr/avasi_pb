<?php

namespace App\Actions;

use App\Models\Context;
use App\Models\ContextEntry;
use Illuminate\Support\Facades\DB;

/**
 * Copies a context (segmentation and its own entries) next to it. Children,
 * creatives and links stay with the original.
 */
class DuplicateContext
{
    public function handle(Context $context): Context
    {
        return DB::transaction(function () use ($context): Context {
            $copy = $context->replicate(['created_at', 'updated_at']);
            $copy->name = mb_substr(__('contexts.copy_name', ['name' => $context->name]), 0, 120);
            $copy->save();

            $context->entries()->get()->each(function (ContextEntry $entry) use ($copy): void {
                $duplicate = $entry->replicate(['created_at', 'updated_at']);
                $duplicate->context_id = $copy->id;
                $duplicate->save();
            });

            return $copy;
        });
    }
}
