<?php

namespace Database\Factories;

use App\Enums\CreativeOwner;
use App\Enums\CreativeSource;
use App\Models\Context;
use App\Models\Creative;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Creative>
 */
class CreativeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'context_id' => Context::factory(),
            'account_id' => fn (array $attributes) => Context::withoutGlobalScope(Context::ACCOUNT_SCOPE)->whereKey($attributes['context_id'])->value('account_id'),
            'source' => CreativeSource::LibraryProvider,
            'external_id' => (string) fake()->unique()->numerify('##########'),
            'owner' => CreativeOwner::Competitor,
            'advertiser' => fake()->company(),
            'platforms' => ['facebook', 'instagram'],
            'is_active' => true,
            'started_at' => now()->subDays(10),
            'body' => fake()->sentence(12),
            'headline' => fake()->sentence(3),
            'cta' => 'Saiba mais',
            'link' => 'https://'.fake()->domainName(),
            'media_type' => 'image',
        ];
    }

    public function discarded(): static
    {
        return $this->state(fn (): array => ['discarded_at' => now()]);
    }
}
