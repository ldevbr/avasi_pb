<?php

namespace Database\Factories;

use App\Enums\ComponentReviewStatus;
use App\Models\ComponentReview;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComponentReview>
 */
class ComponentReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'component' => 'hero.'.fake()->unique()->slug(2).'-'.fake()->numberBetween(1, 99999),
            'status' => ComponentReviewStatus::Approved,
            'reviewed_at' => now(),
        ];
    }

    public function rejected(): static
    {
        return $this->state(['status' => ComponentReviewStatus::Rejected]);
    }
}
