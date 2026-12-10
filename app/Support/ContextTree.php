<?php

namespace App\Support;

use App\Models\Context;
use Illuminate\Support\Collection;

/**
 * The current account's contexts flattened in tree order (each parent
 * followed by its children, by name), with depth and full path.
 */
final class ContextTree
{
    /**
     * @return list<array{context: Context, depth: int, path: string}>
     */
    public static function rows(): array
    {
        /** @var Collection<int|string, Collection<int, Context>> $byParent */
        $byParent = Context::query()->orderBy('name')->get()->groupBy(fn (Context $context): int => $context->parent_id ?? 0);
        $rows = [];

        $walk = function (int $parentId, int $depth, string $prefix) use (&$walk, &$rows, $byParent): void {
            if ($depth >= Context::MAX_DEPTH) {
                return;
            }

            foreach ($byParent->get($parentId, collect()) as $context) {
                $path = $prefix === '' ? $context->name : $prefix.' › '.$context->name;
                $rows[] = ['context' => $context, 'depth' => $depth, 'path' => $path];
                $walk($context->id, $depth + 1, $path);
            }
        };

        $walk(0, 0, '');

        return $rows;
    }

    /**
     * Select options id => path, optionally leaving out a context and its
     * descendants (the places it cannot be moved to).
     *
     * @return array<int, string>
     */
    public static function options(?Context $without = null): array
    {
        $excluded = $without !== null ? [$without->id, ...$without->descendantIds()] : [];

        return collect(self::rows())
            ->reject(fn (array $row): bool => in_array($row['context']->id, $excluded, true))
            ->mapWithKeys(fn (array $row): array => [$row['context']->id => $row['path']])
            ->all();
    }

    /**
     * Ids in tree order, for sorting queries.
     *
     * @return list<int>
     */
    public static function orderedIds(): array
    {
        return array_map(fn (array $row): int => $row['context']->id, self::rows());
    }
}
