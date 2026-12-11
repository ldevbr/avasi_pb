<?php

namespace Database\Factories;

use App\Enums\AutomationTaskStatus;
use App\Models\Account;
use App\Models\AutomationTask;
use App\Support\AutomationTypes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AutomationTask>
 */
class AutomationTaskFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'account_id' => Account::factory(),
            'type' => AutomationTypes::ADS_LIBRARY_SEARCH,
            'payload' => ['search_type' => 'keyword', 'term' => fake()->word(), 'country' => 'BR', 'platform' => null, 'active_only' => true, 'limit' => 50],
            'status' => AutomationTaskStatus::Pending,
        ];
    }

    public function sent(): static
    {
        return $this->state(['status' => AutomationTaskStatus::Sent, 'sent_at' => now()]);
    }
}
