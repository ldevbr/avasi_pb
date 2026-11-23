<?php

namespace Database\Factories;

use App\Enums\AnnouncementAudience;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'body' => '<p>'.fake()->sentence().'</p>',
            'audience_type' => AnnouncementAudience::All,
            'audience_ids' => null,
            'channels' => ['database'],
            'sent_by' => User::factory(),
            'sent_at' => now(),
            'recipients_count' => 0,
        ];
    }
}
