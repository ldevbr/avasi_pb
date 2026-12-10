<?php

namespace Database\Factories;

use App\Enums\ContextEntryKind;
use App\Models\Context;
use App\Models\ContextEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContextEntry>
 */
class ContextEntryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'context_id' => Context::factory(),
            'account_id' => fn (array $attributes) => Context::withoutGlobalScope(Context::ACCOUNT_SCOPE)->whereKey($attributes['context_id'])->value('account_id'),
            'kind' => ContextEntryKind::Competitor,
            'data' => ['name' => fake()->company(), 'website' => fake()->domainName()],
        ];
    }

    /**
     * @param  array<string, string>  $data
     */
    public function kind(ContextEntryKind $kind, array $data): static
    {
        return $this->state(fn (): array => ['kind' => $kind, 'data' => $data]);
    }
}
