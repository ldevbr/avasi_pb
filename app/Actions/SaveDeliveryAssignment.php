<?php

namespace App\Actions;

use App\Enums\PageVersionStatus;
use App\Models\DeliveryProfile;
use App\Models\Domain;
use App\Models\Page;
use App\Support\CurrentAccount;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

final class SaveDeliveryAssignment
{
    public function handle(Domain|Page $target, int|string|null $profileId, int|string|null $fallbackId = null,
        int|string|null $matchedVariantId = null,
        int|string|null $fallbackVariantId = null,
    ): void {
        abort_unless((int) $target->account_id === app(CurrentAccount::class)->id(), 403);
        Gate::authorize('update', $target);
        Gate::authorize('viewAny', DeliveryProfile::class);

        if (filled($profileId) && ! self::profiles($target)->whereKey($profileId)->exists()) {
            throw ValidationException::withMessages(['delivery_profile_id' => __('delivery_profiles.invalid_profile')]);
        }

        $changes = ['delivery_profile_id' => filled($profileId) ? $profileId : null];

        if ($target instanceof Page) {
            if (filled($fallbackId) && ! self::fallbacks($target)->whereKey($fallbackId)->exists()) {
                throw ValidationException::withMessages(['fallback_page_id' => __('delivery_profiles.invalid_fallback')]);
            }

            if (filled($fallbackId) && filled($fallbackVariantId)) {
                throw ValidationException::withMessages(['fallback_variant_id' => __('delivery_profiles.one_fallback')]);
            }

            foreach (['matched_variant_id' => $matchedVariantId, 'fallback_variant_id' => $fallbackVariantId] as $field => $id) {
                if (filled($id) && ! $target->deliverableVariants()->whereKey($id)->exists()) {
                    throw ValidationException::withMessages([$field => __('delivery_profiles.invalid_variant')]);
                }

                $changes[$field] = filled($id) ? $id : null;
            }

            $changes['fallback_page_id'] = filled($fallbackId) ? $fallbackId : null;
        }

        $target->forceFill($changes)->save();
    }

    /** @return Builder<DeliveryProfile> */
    public static function profiles(Domain|Page $target): Builder
    {
        return DeliveryProfile::query()->where('account_id', $target->account_id);
    }

    /** @return Builder<Page> */
    public static function fallbacks(Page $page): Builder
    {
        return Page::query()
            ->where('account_id', $page->account_id)
            ->where('site_id', $page->site_id)
            ->whereKeyNot($page->getKey())
            ->whereHas('versions', fn (Builder $query) => $query->where('page_versions.status', PageVersionStatus::Published));
    }
}
