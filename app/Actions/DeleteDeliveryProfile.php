<?php

namespace App\Actions;

use App\Models\DeliveryProfile;
use App\Models\Domain;
use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Deletes a delivery profile. Domains that had it as their default and
 * pages that used it as an override stop using it first, so pages go back
 * to inheriting the domain's profile. The pages' variant and fallback
 * choices stay, ready for the next profile.
 */
final class DeleteDeliveryProfile
{
    public function handle(DeliveryProfile $profile): void
    {
        Gate::authorize('delete', $profile);

        DB::transaction(function () use ($profile): void {
            self::pages($profile)->update(['delivery_profile_id' => null]);
            self::domains($profile)->update(['delivery_profile_id' => null]);

            $profile->delete();
        });
    }

    /**
     * How many pages and domains use `$profile`, for the confirmation.
     *
     * @return array{pages: int, domains: int}
     */
    public static function usage(DeliveryProfile $profile): array
    {
        return [
            'pages' => self::pages($profile)->count(),
            'domains' => self::domains($profile)->count(),
        ];
    }

    /** @return Builder<Page> */
    private static function pages(DeliveryProfile $profile): Builder
    {
        return Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)->where('delivery_profile_id', $profile->getKey());
    }

    /** @return Builder<Domain> */
    private static function domains(DeliveryProfile $profile): Builder
    {
        return Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)->where('delivery_profile_id', $profile->getKey());
    }
}
