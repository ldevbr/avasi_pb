<?php

namespace App\Actions;

use App\Models\ComponentReview;
use App\Models\PageVersion;
use App\Models\SavedBlock;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Brings back what a `MigrateLegacyBlocks` run changed: the blocks and
 * update time of the page versions, the saved blocks and the review
 * decisions, from the most recent backup or the one given. For going back
 * after reverting the removal of the old catalog.
 */
class RestoreLegacyBlocks
{
    /**
     * @param  string|null  $file  backup file name or path; null = most recent
     * @return array{versions: int, saved: int, reviews: int}
     */
    public function handle(?string $file = null): array
    {
        $disk = Storage::disk('local');
        $path = $file === null
            ? collect($disk->files(MigrateLegacyBlocks::BACKUP_FOLDER))->filter(fn (string $name): bool => str_ends_with($name, '.json'))->sort()->last()
            : (str_starts_with($file, MigrateLegacyBlocks::BACKUP_FOLDER.'/') ? $file : MigrateLegacyBlocks::BACKUP_FOLDER.'/'.basename($file));

        if ($path === null || ! $disk->exists($path)) {
            return ['versions' => 0, 'saved' => 0, 'reviews' => 0];
        }

        $backup = (array) json_decode((string) $disk->get($path), true);
        $counts = ['versions' => 0, 'saved' => 0, 'reviews' => 0];

        DB::transaction(function () use ($backup, &$counts): void {
            foreach ($backup['versions'] ?? [] as $row) {
                $version = PageVersion::withoutGlobalScope(PageVersion::ACCOUNT_SCOPE)->find($row['id']);

                if ($version !== null) {
                    $version->timestamps = false;
                    $version->blocks = $row['blocks'];
                    $version->updated_at = $row['updated_at'] === null ? now() : Carbon::parse($row['updated_at']);
                    $version->save();
                    $counts['versions']++;
                }
            }

            foreach ($backup['saved_blocks'] ?? [] as $row) {
                $saved = SavedBlock::withoutGlobalScope(SavedBlock::ACCOUNT_SCOPE)->find($row['id']);

                if ($saved !== null) {
                    $saved->component = $row['component'];
                    $saved->block = $row['block'];
                    $saved->save();
                    $counts['saved']++;
                }
            }

            foreach ($backup['reviews'] ?? [] as $row) {
                ComponentReview::query()->updateOrCreate(['component' => $row['component']], [
                    'status' => $row['status'],
                    'reviewed_by' => $row['reviewed_by'] !== null && User::query()->whereKey($row['reviewed_by'])->exists() ? $row['reviewed_by'] : null,
                    'reviewed_at' => $row['reviewed_at'] === null ? null : Carbon::parse($row['reviewed_at']),
                ]);
                $counts['reviews']++;
            }
        });

        return $counts;
    }
}
