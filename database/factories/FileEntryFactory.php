<?php

namespace Database\Factories;

use App\Enums\FileEntryType;
use App\Models\FileEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FileEntry>
 */
class FileEntryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parent_id' => null,
            'type' => FileEntryType::File,
            'name' => fake()->unique()->word().'.pdf',
            'mime_type' => 'application/pdf',
            'size' => fake()->numberBetween(1000, 500000),
            'created_by' => null,
        ];
    }

    public function folder(): static
    {
        return $this->state(fn (): array => [
            'type' => FileEntryType::Folder,
            'name' => fake()->unique()->word(),
            'mime_type' => null,
            'size' => null,
        ]);
    }
}
