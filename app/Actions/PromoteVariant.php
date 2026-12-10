<?php

namespace App\Actions;

use App\Enums\PageVariantStatus;
use App\Models\PageVariant;
use Illuminate\Support\Facades\DB;

/**
 * "Promover vencedora": the variant gets 100% of the A/B traffic and every
 * other variant is paused.
 */
class PromoteVariant
{
    public function handle(PageVariant $winner): void
    {
        DB::transaction(function () use ($winner): void {
            foreach ($winner->page->variants()->get() as $variant) {
                $variant->update($variant->is($winner)
                    ? ['weight' => 100, 'status' => PageVariantStatus::Active]
                    : ['weight' => 0, 'status' => PageVariantStatus::Paused]);
            }
        });
    }
}
