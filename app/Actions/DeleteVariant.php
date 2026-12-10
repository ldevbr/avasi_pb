<?php

namespace App\Actions;

use App\Models\PageVariant;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Deletes a variant with its versions and the delivery rules pointing to it.
 * A page always keeps at least one variant.
 */
class DeleteVariant
{
    public function handle(PageVariant $variant): void
    {
        $page = $variant->page;

        if ($page->variants()->count() <= 1) {
            throw new InvalidArgumentException('A page needs at least one variant.');
        }

        DB::transaction(function () use ($variant, $page): void {
            $page->update(['delivery_rules' => array_values(array_filter(
                $page->delivery_rules ?? [],
                fn (array $rule): bool => (int) ($rule['variant_id'] ?? 0) !== $variant->id,
            ))]);

            $variant->delete();
        });
    }
}
