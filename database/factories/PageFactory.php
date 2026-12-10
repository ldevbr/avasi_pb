<?php

namespace Database\Factories;

use App\Enums\PageDeliveryMode;
use App\Models\Page;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * A page without variants; use `withVariant()` for the usual A variant.
 *
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_id' => Site::factory(),
            'account_id' => fn (array $attributes) => Site::withoutGlobalScope(Site::ACCOUNT_SCOPE)
                ->whereKey($attributes['site_id'])
                ->value('account_id'),
            'path' => '/'.fake()->unique()->slug(2),
            'title' => fake()->sentence(3),
            'is_home' => false,
            'delivery_mode' => PageDeliveryMode::Single,
        ];
    }

    public function home(): static
    {
        return $this->state(fn (array $attributes) => ['is_home' => true]);
    }
}
