<?php

namespace Database\Seeders;

use App\Actions\MigrateLegacyBlocks;
use Illuminate\Database\Seeder;

/**
 * Moves every block of the old component catalog to the layout of its type
 * and removes the review decisions of components that no longer exist. Run
 * by hand (`php artisan db:seed --class=MigrateBlocksToLayoutsSeeder
 * --force`), never from DatabaseSeeder. Safe to run again; a run that
 * changes something writes a backup that RestoreLegacyBlocksSeeder brings
 * back.
 */
class MigrateBlocksToLayoutsSeeder extends Seeder
{
    public function run(MigrateLegacyBlocks $migrate): void
    {
        $report = $migrate->handle();

        foreach ($report['keys'] as $key => $entry) {
            $this->command?->line($entry['target'] === null
                ? __('components.migration.no_target', ['from' => $key, 'count' => $entry['count']])
                : __('components.migration.key', ['from' => $key, 'to' => $entry['target'], 'count' => $entry['count']]));
        }

        if ($report['dropped'] !== []) {
            $this->command?->line(__('components.migration.dropped', ['fields' => collect($report['dropped'])->map(fn (int $count, string $field): string => "{$field} ({$count})")->implode(', ')]));
        }

        if ($report['backup'] === null) {
            $this->command?->info(__('components.migration.nothing'));

            return;
        }

        $this->command?->info(__('components.migration.summary', ['versions' => $report['versions'], 'saved' => $report['saved'], 'reviews' => $report['reviews']]));
        $this->command?->line(__('components.migration.backup', ['path' => $report['backup']]));
    }
}
