<?php

namespace Database\Seeders;

use App\Actions\RestoreLegacyBlocks;
use Illuminate\Database\Seeder;

/**
 * Brings back what MigrateBlocksToLayoutsSeeder changed, from its most
 * recent backup or the file named in the PB_MIGRATION_BACKUP environment
 * variable of the command. Run by hand after
 * reverting the removal of the old catalog:
 * `php artisan db:seed --class=RestoreLegacyBlocksSeeder --force`.
 */
class RestoreLegacyBlocksSeeder extends Seeder
{
    public function run(RestoreLegacyBlocks $restore): void
    {
        $file = getenv('PB_MIGRATION_BACKUP');
        $counts = $restore->handle(is_string($file) && $file !== '' ? $file : null);

        $this->command?->info(array_sum($counts) === 0
            ? __('components.migration.no_backup')
            : __('components.migration.restored', $counts));
    }
}
