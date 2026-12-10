<?php

namespace Database\Factories;

use App\Enums\PageVariantStatus;
use App\Models\Page;
use App\Models\PageVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageVariant>
 */
class PageVariantFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page_id' => Page::factory(),
            'account_id' => fn (array $attributes) => Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)
                ->whereKey($attributes['page_id'])
                ->value('account_id'),
            'key' => 'A',
            'weight' => 100,
            'status' => PageVariantStatus::Active,
        ];
    }
}
