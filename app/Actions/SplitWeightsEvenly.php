<?php

namespace App\Actions;

use App\Enums\PageVariantStatus;
use App\Models\Page;

/**
 * "Dividir igualmente": active A/B variants share 100%; the remainder goes
 * to the first ones. Paused and rule-only variants get 0.
 */
class SplitWeightsEvenly
{
    public function handle(Page $page): void
    {
        $variants = $page->variants()->get();
        $active = $variants->filter(fn ($variant): bool => $variant->status === PageVariantStatus::Active)->values();
        $share = $active->isEmpty() ? 0 : intdiv(100, $active->count());
        $remainder = $active->isEmpty() ? 0 : 100 - $share * $active->count();

        foreach ($variants as $variant) {
            $index = $active->search(fn ($candidate): bool => $candidate->is($variant));
            $variant->update(['weight' => $index === false ? 0 : $share + ($index < $remainder ? 1 : 0)]);
        }
    }
}
