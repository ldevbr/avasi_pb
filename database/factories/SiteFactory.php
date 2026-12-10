<?php

namespace Database\Factories;

use App\Enums\SiteStatus;
use App\Models\Account;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Site>
 */
class SiteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'account_id' => Account::factory(),
            'name' => fake()->company(),
            'slug' => fake()->unique()->slug(3),
            'status' => SiteStatus::Active,
        ];
    }

    /**
     * Indicate that the site is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SiteStatus::Archived,
        ]);
    }
}
