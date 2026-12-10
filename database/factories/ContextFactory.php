<?php

namespace Database\Factories;

use App\Enums\ContextType;
use App\Models\Account;
use App\Models\Context;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Context>
 */
class ContextFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'account_id' => Account::factory(),
            'type' => ContextType::Company,
            'name' => fake()->company(),
        ];
    }

    /**
     * A child of `$parent`, in the same account.
     */
    public function childOf(Context $parent, ContextType $type = ContextType::Product): static
    {
        return $this->state(fn (): array => ['account_id' => $parent->account_id, 'parent_id' => $parent->id, 'type' => $type]);
    }
}
