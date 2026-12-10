<?php

namespace Database\Factories;

use App\Enums\PageVersionStatus;
use App\Models\PageVariant;
use App\Models\PageVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * A draft without blocks unless a state says otherwise.
 *
 * @extends Factory<PageVersion>
 */
class PageVersionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page_variant_id' => PageVariant::factory(),
            'account_id' => fn (array $attributes) => PageVariant::withoutGlobalScope(PageVariant::ACCOUNT_SCOPE)
                ->whereKey($attributes['page_variant_id'])
                ->value('account_id'),
            'status' => PageVersionStatus::Draft,
            'blocks' => [],
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PageVersionStatus::Published,
            'published_at' => now(),
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PageVersionStatus::Archived,
            'published_at' => now()->subDay(),
        ]);
    }

    /**
     * @param  list<array<string, mixed>>  $blocks
     */
    public function withBlocks(array $blocks): static
    {
        return $this->state(fn (array $attributes) => ['blocks' => $blocks]);
    }
}
