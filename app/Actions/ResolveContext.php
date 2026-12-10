<?php

namespace App\Actions;

use App\Enums\ContextEntryKind;
use App\Models\Context;
use App\Models\ContextEntry;
use App\Models\ContextExclusion;
use App\Models\Creative;
use App\Models\Form;
use App\Models\Page;
use App\Models\PageVariant;
use App\Models\Site;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Effective context ("resolved package") of a context or of an entity with
 * linked contexts. Down a chain of ancestors, lists accumulate minus the
 * entries hidden along the way; keyed entries and segmentation values of a
 * child replace the parent's. Several contexts are united in the given
 * order, later ones replacing earlier keyed values.
 *
 * @phpstan-type ResolvedEntry array{entry: ContextEntry, context: Context, inherited: bool}
 * @phpstan-type Resolved array{contexts: list<Context>, segmentation: array<string, mixed>, entries: array<string, list<ResolvedEntry>>, references: list<Creative>}
 */
class ResolveContext
{
    /**
     * @return Resolved
     */
    public function forContext(Context $context): array
    {
        return $this->forContexts([$context]);
    }

    /**
     * @param  iterable<Context>  $contexts
     * @return Resolved
     */
    public function forContexts(iterable $contexts): array
    {
        $resolved = ['contexts' => [], 'segmentation' => [], 'entries' => [], 'references' => []];
        $seen = [];

        foreach ($contexts as $context) {
            if (isset($seen[$context->id])) {
                continue;
            }

            $seen[$context->id] = true;
            $resolved = $this->merge($resolved, $this->resolveChain($context));
        }

        $resolved['entries'] = array_map(fn (array $items): array => array_values($items), $resolved['entries']);

        return $resolved;
    }

    /**
     * Contexts that apply to an entity: those of its parents first (site,
     * then page, then variant), then its own.
     *
     * @return Resolved
     */
    public function forEntity(Model $entity): array
    {
        return $this->forContexts($this->contextsOf($entity));
    }

    /**
     * @return Collection<int, Context>
     */
    public function contextsOf(Model $entity): Collection
    {
        $owners = match (true) {
            $entity instanceof PageVariant => [$entity->page->site, $entity->page, $entity],
            $entity instanceof Page, $entity instanceof Form => [$entity->site, $entity],
            $entity instanceof Site => [$entity],
            default => [],
        };

        return collect($owners)->flatMap(fn (Model $owner): Collection => $owner->contexts()->get())->values();
    }

    /**
     * The package handed to AI tools, with plain keys and values.
     *
     * @param  Resolved  $resolved
     * @return array<string, mixed>
     */
    public function package(array $resolved): array
    {
        $package = [
            'contexts' => array_map(fn (Context $context): string => "{$context->name} ({$context->type->value})", $resolved['contexts']),
            'segmentation' => $resolved['segmentation'],
        ];

        foreach (ContextEntryKind::cases() as $kind) {
            $package[$kind->value] = array_map(
                fn (array $item): array => array_filter($item['entry']->data, fn (mixed $value): bool => filled($value)),
                $resolved['entries'][$kind->value] ?? [],
            );
        }

        $package['reference_creatives'] = array_map(fn (Creative $creative): array => array_filter([
            'owner' => $creative->owner->value,
            'advertiser' => $creative->advertiser,
            'body' => $creative->body,
            'headline' => $creative->headline,
            'cta' => $creative->cta,
            'hook' => $creative->hook,
            'angle' => $creative->angle,
            'result' => $creative->result?->value,
        ], fn (mixed $value): bool => filled($value)), $resolved['references']);

        return $package;
    }

    /**
     * @return Resolved
     */
    private function resolveChain(Context $context): array
    {
        $chain = $context->chain();
        $ids = $chain->modelKeys();
        $depth = array_flip($ids);
        $byId = $chain->keyBy('id');

        $segmentation = [];
        foreach ($chain as $node) {
            foreach (Context::SEGMENTATION as $field) {
                if (filled($node->{$field})) {
                    $segmentation[$field] = $node->{$field};
                }
            }
        }

        $hidden = ContextExclusion::query()->whereIn('context_id', $ids)->pluck('context_entry_id')->all();

        $entries = ContextEntry::query()
            ->whereIn('context_id', $ids)
            ->whereNotIn('id', $hidden)
            ->with('media')
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->sortBy(fn (ContextEntry $entry): int => $depth[$entry->context_id])
            ->values();

        $grouped = [];
        foreach ($entries as $entry) {
            $item = ['entry' => $entry, 'context' => $byId[$entry->context_id], 'inherited' => $entry->context_id !== $context->id];

            if ($entry->kind->isKeyed()) {
                $grouped[$entry->kind->value][$entry->overrideKey()] = $item;
            } else {
                $grouped[$entry->kind->value]['#'.$entry->id] = $item;
            }
        }

        $references = Creative::query()
            ->catalogued()
            ->where('is_reference', true)
            ->where(fn ($query) => $query->whereIn('context_id', $ids)->orWhereHas('linkedContexts', fn ($linked) => $linked->whereKey($ids)))
            ->latest('started_at')
            ->get()
            ->all();

        return [
            'contexts' => $chain->all(),
            'segmentation' => $segmentation,
            'entries' => $grouped,
            'references' => $references,
        ];
    }

    /**
     * @param  array<string, mixed>  $into
     * @param  array<string, mixed>  $from
     * @return Resolved
     */
    private function merge(array $into, array $from): array
    {
        foreach ($from['contexts'] as $context) {
            if (! in_array($context->id, array_map(fn (Context $known): int => $known->id, $into['contexts']), true)) {
                $into['contexts'][] = $context;
            }
        }

        foreach ($from['segmentation'] as $field => $value) {
            $into['segmentation'][$field] = $field === 'platforms'
                ? array_values(array_unique([...($into['segmentation'][$field] ?? []), ...$value]))
                : $value;
        }

        foreach ($from['entries'] as $kind => $items) {
            $into['entries'][$kind] = array_merge($into['entries'][$kind] ?? [], $items);
        }

        $into['references'] = collect([...$into['references'], ...$from['references']])->unique('id')->values()->all();

        return $into;
    }
}
