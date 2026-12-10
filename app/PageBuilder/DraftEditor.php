<?php

namespace App\PageBuilder;

use App\Enums\PageVersionStatus;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Shared by the block Actions: opens the variant's draft (created from the
 * published blocks on the first change) and applies a change to its blocks
 * under a row lock, so two quick edits never overwrite each other.
 */
final class DraftEditor
{
    public function __construct(private readonly ComponentRegistry $registry) {}

    /**
     * The draft of `$variant`, created from the published blocks when the
     * variant has none.
     */
    public function draft(PageVariant $variant, ?User $actor = null): PageVersion
    {
        $draft = $variant->versions()->where('status', PageVersionStatus::Draft)->first();

        if ($draft !== null) {
            return $draft;
        }

        $published = $variant->versions()->where('status', PageVersionStatus::Published)->first();

        $draft = new PageVersion([
            'status' => PageVersionStatus::Draft,
            'blocks' => $published?->blocks ?? [],
            'created_by' => $actor?->getKey(),
        ]);
        $draft->account_id = $variant->account_id;
        $variant->versions()->save($draft);
        $variant->unsetRelation('draftVersion');

        return $draft;
    }

    /**
     * Replaces the draft blocks with `$change($blocks)` and returns the
     * value the closure left in `$result`.
     *
     * @param  Closure(list<array<string, mixed>>, mixed&): list<array<string, mixed>>  $change
     */
    public function change(PageVariant $variant, Closure $change, ?User $actor = null): mixed
    {
        return DB::transaction(function () use ($variant, $change, $actor): mixed {
            $draft = PageVersion::query()->whereKey($this->draft($variant, $actor)->getKey())->lockForUpdate()->firstOrFail();
            $result = null;

            $draft->blocks = array_values($change($draft->blocks ?? [], $result));
            $draft->save();
            $variant->unsetRelation('draftVersion');

            return $result;
        });
    }

    /**
     * Position of the block with `$blockId`.
     *
     * @param  list<array<string, mixed>>  $blocks
     */
    public function indexOf(array $blocks, string $blockId): int
    {
        foreach ($blocks as $index => $block) {
            if (($block['id'] ?? null) === $blockId) {
                return $index;
            }
        }

        throw new InvalidArgumentException("Block [{$blockId}] is not on this page.");
    }

    public function component(string $key): ComponentDefinition
    {
        return $this->registry->get($key);
    }
}
