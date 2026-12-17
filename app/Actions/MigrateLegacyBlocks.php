<?php

namespace App\Actions;

use App\Models\ComponentReview;
use App\Models\PageVersion;
use App\Models\SavedBlock;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\LegacyBlockMapper;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Moves the blocks of the old component catalog to the layouts of their
 * type, in every page version (draft, scheduled, published and archived, so
 * restoring a version never brings back blocks that vanish) and in the
 * blocks saved by the accounts, and removes the review decisions of keys
 * that are not layouts of the catalog. Every run that changes something
 * first writes a backup (`block-migrations/*.json` on the local disk) that
 * `RestoreLegacyBlocks` brings back. Running again changes nothing.
 */
class MigrateLegacyBlocks
{
    public const string BACKUP_FOLDER = 'block-migrations';

    public function __construct(
        private readonly LegacyBlockMapper $mapper,
        private readonly ComponentRegistry $registry,
    ) {}

    /**
     * @return array{versions: int, saved: int, reviews: int, keys: array<string, array{target: string|null, count: int}>, dropped: array<string, int>, backup: string|null}
     */
    public function handle(): array
    {
        $report = ['versions' => 0, 'saved' => 0, 'reviews' => 0, 'keys' => [], 'dropped' => [], 'backup' => null];
        $versions = [];
        $saved = [];

        foreach (PageVersion::withoutGlobalScope(PageVersion::ACCOUNT_SCOPE)->lazyById() as $version) {
            $blocks = $this->migrateBlocks($version->blocks ?? [], $report);

            if ($blocks !== null) {
                $versions[] = [$version, $blocks];
            }
        }

        foreach (SavedBlock::withoutGlobalScope(SavedBlock::ACCOUNT_SCOPE)->lazyById() as $savedBlock) {
            $blocks = $this->migrateBlocks([[...(array) $savedBlock->block, 'component' => $savedBlock->component]], $report);

            if ($blocks !== null) {
                $saved[] = [$savedBlock, $blocks[0]];
            }
        }

        $catalog = array_keys($this->registry->allIncludingReview());
        $reviews = ComponentReview::query()->whereNotIn('component', $catalog)->get();

        if ($versions === [] && $saved === [] && $reviews->isEmpty()) {
            return $report;
        }

        $report['backup'] = $this->backup($versions, $saved, $reviews);

        DB::transaction(function () use ($versions, $saved, $reviews): void {
            foreach ($versions as [$version, $blocks]) {
                $version->blocks = $blocks;
                $version->updated_at = now();
                $version->save();
            }

            foreach ($saved as [$savedBlock, $block]) {
                $savedBlock->component = $block['component'];
                $savedBlock->block = $block;
                $savedBlock->save();
            }

            $reviews->each->delete();
        });

        return [...$report, 'versions' => count($versions), 'saved' => count($saved), 'reviews' => $reviews->count()];
    }

    /**
     * `$blocks` with the old ones moved to their layouts, or null when none
     * changed. Counts every old key and every dropped field in `$report`.
     *
     * @param  list<mixed>  $blocks
     * @param  array<string, mixed>  $report
     * @return list<mixed>|null
     */
    private function migrateBlocks(array $blocks, array &$report): ?array
    {
        $changed = false;

        foreach ($blocks as $index => $block) {
            if (! is_array($block) || ! $this->mapper->needsMigration($block)) {
                continue;
            }

            $key = (string) ($block['component'] ?? '');
            $target = $this->mapper->targetKey($block);
            $report['keys'][$key] ??= ['target' => $target, 'count' => 0];
            $report['keys'][$key]['count']++;

            if ($target === null) {
                continue;
            }

            $result = $this->mapper->map($block);

            foreach ($result['dropped'] as $field) {
                $report['dropped'][$field] = ($report['dropped'][$field] ?? 0) + 1;
            }

            $blocks[$index] = $result['block'];
            $changed = true;
        }

        return $changed ? $blocks : null;
    }

    /**
     * Writes what is about to change and returns the file path; throws
     * (before anything changes) when the file cannot be written.
     *
     * @param  list<array{PageVersion, list<mixed>}>  $versions
     * @param  list<array{SavedBlock, array<string, mixed>}>  $saved
     * @param  Collection<int, ComponentReview>  $reviews
     */
    private function backup(array $versions, array $saved, Collection $reviews): string
    {
        $path = self::BACKUP_FOLDER.'/'.now()->format('Y-m-d_His_u').'.json';

        $written = Storage::disk('local')->put($path, json_encode([
            'versions' => array_map(fn (array $pair): array => [
                'id' => $pair[0]->getKey(),
                'blocks' => $pair[0]->getOriginal('blocks'),
                'updated_at' => $pair[0]->updated_at?->toIso8601String(),
            ], $versions),
            'saved_blocks' => array_map(fn (array $pair): array => [
                'id' => $pair[0]->getKey(),
                'component' => $pair[0]->component,
                'block' => $pair[0]->block,
            ], $saved),
            'reviews' => $reviews->map(fn (ComponentReview $review): array => [
                'component' => $review->component,
                'status' => $review->status->value,
                'reviewed_by' => $review->reviewed_by,
                'reviewed_at' => $review->reviewed_at?->toIso8601String(),
            ])->values()->all(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

        if ($written !== true) {
            throw new RuntimeException("Could not write the migration backup [{$path}]; nothing was changed.");
        }

        return $path;
    }
}
