<?php

namespace Database\Factories;

use App\Enums\AccountRole;
use App\Enums\AccountStatus;
use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'slug' => fake()->unique()->slug(3),
            'status' => AccountStatus::Active,
        ];
    }

    /**
     * Indicate that the account is suspended.
     */
    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AccountStatus::Suspended,
        ]);
    }

    /**
     * Attach `$user` to the account as its owner.
     */
    public function ownedBy(User $user): static
    {
        return $this->afterCreating(function (Account $account) use ($user): void {
            $account->users()->attach($user, ['role' => AccountRole::Owner->value]);
        });
    }
}
