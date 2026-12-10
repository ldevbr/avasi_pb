<?php

namespace App\Actions;

use App\Enums\PageDeliveryMode;
use App\Enums\PageVariantStatus;
use App\Models\Page;
use App\PageBuilder\FormSchema;
use App\PageBuilder\VariantChooser;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * How a page picks its variant: mode, days a visitor keeps the variant and
 * the ordered delivery rules. With A/B, active variants must add up to 100%.
 * Takes effect on the next visit (only published versions are served).
 */
class SaveDelivery
{
    /**
     * Days a visitor may be kept on the same variant.
     *
     * @var list<int>
     */
    public const array STICKY_DAYS = [0, 1, 7, 14, 30, 60, 90];

    /**
     * @param  list<array<string, mixed>>  $rules
     */
    public function handle(Page $page, PageDeliveryMode $mode, int $stickyDays, array $rules): Page
    {
        if (! in_array($stickyDays, self::STICKY_DAYS, true)) {
            throw ValidationException::withMessages(['sticky_days' => __('variants.validation.sticky')]);
        }

        $variantIds = $page->variants()->pluck('id')->all();
        $normalized = [];

        foreach (array_values($rules) as $index => $rule) {
            $conditions = [];

            foreach (array_values((array) ($rule['conditions'] ?? [])) as $condition) {
                if (! in_array($condition['source'] ?? null, VariantChooser::SOURCES, true) || ! in_array($condition['operator'] ?? null, FormSchema::OPERATORS, true)) {
                    throw ValidationException::withMessages(["rules.{$index}.conditions" => __('variants.validation.condition')]);
                }

                $conditions[] = ['source' => $condition['source'], 'operator' => $condition['operator'], 'value' => mb_substr(trim((string) ($condition['value'] ?? '')), 0, 120)];
            }

            if ($conditions === [] || ! in_array((int) ($rule['variant_id'] ?? 0), $variantIds, true)) {
                throw ValidationException::withMessages(["rules.{$index}" => __('variants.validation.rule')]);
            }

            $normalized[] = [
                'id' => is_string($rule['id'] ?? null) && $rule['id'] !== '' ? $rule['id'] : (string) Str::uuid(),
                'match' => ($rule['match'] ?? 'all') === 'any' ? 'any' : 'all',
                'conditions' => $conditions,
                'variant_id' => (int) $rule['variant_id'],
            ];
        }

        if ($mode !== PageDeliveryMode::Single) {
            $total = (int) $page->variants()->where('status', PageVariantStatus::Active)->sum('weight');

            if ($total !== 100) {
                throw ValidationException::withMessages(['weights' => __('variants.validation.total', ['total' => $total])]);
            }
        }

        $page->update(['delivery_mode' => $mode, 'sticky_days' => $stickyDays, 'delivery_rules' => $normalized]);

        return $page;
    }
}
