<?php

namespace App\Actions;

use App\Enums\PageVariantStatus;
use App\Models\PageVariant;
use Illuminate\Validation\ValidationException;

/**
 * Name, A/B weight (0-100) or status of a variant.
 */
class UpdateVariant
{
    /**
     * @param  array{name?: string|null, weight?: int|string, status?: PageVariantStatus|string}  $changes
     */
    public function handle(PageVariant $variant, array $changes): PageVariant
    {
        $update = [];

        if (array_key_exists('name', $changes)) {
            $update['name'] = filled($changes['name']) ? mb_substr(trim((string) $changes['name']), 0, 80) : null;
        }

        if (array_key_exists('weight', $changes)) {
            if (! is_numeric($changes['weight']) || $changes['weight'] < 0 || $changes['weight'] > 100) {
                throw ValidationException::withMessages(['weight' => __('variants.validation.weight')]);
            }

            $update['weight'] = (int) $changes['weight'];
        }

        if (array_key_exists('status', $changes)) {
            $update['status'] = $changes['status'] instanceof PageVariantStatus ? $changes['status'] : PageVariantStatus::from($changes['status']);
        }

        $variant->update($update);

        return $variant;
    }
}
