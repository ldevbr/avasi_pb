<?php

namespace App\PageBuilder;

use App\Enums\ComponentReviewStatus;
use App\Models\ComponentReview;
use InvalidArgumentException;

/**
 * Catalog of block components: one per layout, discovered from
 * `resources/views/page-builder/components/{type}/schema.php` (the fields of
 * the type) and `{type}/{layout}/layout.php` + `view.blade.php`. Adding a
 * layout is adding a folder: there is no class per component and no map.
 *
 * Folders in the old format (`{category}/{name}/schema.php`) are legacy:
 * `find()` still returns them so existing blocks render, but they stay out
 * of `all()` (store and editor).
 *
 * Components in review (`'status' => 'review'`) stay out of `all()`,
 * `find()` and `get()` (store, editor and pages) until the platform team
 * approves them in the admin panel (`component_reviews`); the validation
 * command, the signed neutral preview and the admin panel see all of them.
 * Outside production, `platform.show_review_components` lets every one in,
 * so they can be tried in the editor before approval.
 */
final class ComponentRegistry
{
    /**
     * Categories in store order.
     *
     * @var list<string>
     */
    public const array CATEGORIES = [
        'navigation', 'hero', 'benefits', 'testimonials', 'social-proof', 'pricing', 'faq', 'cta', 'form', 'countdown', 'footer',
    ];

    /**
     * @var array<string, ComponentDefinition>|null
     */
    private ?array $components = null;

    public function __construct(private readonly string $path) {}

    /**
     * Folder that holds the `{category}/{name}` component folders.
     */
    public function path(): string
    {
        return $this->path;
    }

    /**
     * Published components (plus the ones in review when the local option
     * is on), in store order.
     *
     * @return array<string, ComponentDefinition>
     */
    public function all(): array
    {
        return array_filter($this->renderable(), fn (ComponentDefinition $component): bool => ! $component->legacy);
    }

    /**
     * Layouts of `$type` in the catalog (no legacy), in store order.
     *
     * @return array<string, ComponentDefinition>
     */
    public function layoutsOf(string $type): array
    {
        return array_filter($this->all(), fn (ComponentDefinition $component): bool => $component->category === $type);
    }

    /**
     * Published components and the approved ones in review, legacy
     * included: what a page may render.
     *
     * @return array<string, ComponentDefinition>
     */
    private function renderable(): array
    {
        if ($this->showsComponentsInReview()) {
            return $this->allIncludingReview();
        }

        $decisions = null;

        return array_filter($this->allIncludingReview(), function (ComponentDefinition $component) use (&$decisions): bool {
            if (! $component->isInReview()) {
                return true;
            }

            $decisions ??= ComponentReview::decisions();

            return ($decisions[$component->key] ?? null) === ComponentReviewStatus::Approved->value;
        });
    }

    /**
     * Review status of a component in review: approved, rejected or pending
     * (decided in the admin panel); null for a published component.
     */
    public function reviewStatus(ComponentDefinition $component): ?ComponentReviewStatus
    {
        if (! $component->isInReview()) {
            return null;
        }

        return ComponentReviewStatus::tryFrom(ComponentReview::decisions()[$component->key] ?? '') ?? ComponentReviewStatus::Pending;
    }

    /**
     * Every component, published or in review.
     *
     * @return array<string, ComponentDefinition>
     */
    public function allIncludingReview(): array
    {
        return $this->components ??= $this->discover();
    }

    /**
     * A component a page may render (legacy included), or null.
     */
    public function find(string $key): ?ComponentDefinition
    {
        return $this->renderable()[$key] ?? null;
    }

    public function findIncludingReview(string $key): ?ComponentDefinition
    {
        return $this->allIncludingReview()[$key] ?? null;
    }

    public function get(string $key): ComponentDefinition
    {
        return $this->find($key) ?? throw new InvalidArgumentException("Unknown component [{$key}].");
    }

    /**
     * Number of components per category, only categories that have some.
     *
     * @return array<string, int>
     */
    public function categoryCounts(): array
    {
        $counts = array_fill_keys(self::CATEGORIES, 0);

        foreach ($this->all() as $component) {
            $counts[$component->category] = ($counts[$component->category] ?? 0) + 1;
        }

        return array_filter($counts);
    }

    private function showsComponentsInReview(): bool
    {
        return config('platform.show_review_components') === true && ! app()->isProduction();
    }

    /**
     * @return array<string, ComponentDefinition>
     */
    private function discover(): array
    {
        $components = [];
        $typeSchemas = [];

        foreach (glob($this->path.'/*/*/layout.php') ?: [] as $file) {
            $directory = dirname($file);
            $type = basename(dirname($directory));

            if (is_file("{$directory}/schema.php")) {
                throw new InvalidArgumentException("Component folder [{$directory}] has both layout.php and schema.php.");
            }

            if (! is_file(dirname($directory).'/schema.php')) {
                throw new InvalidArgumentException("Layout [{$directory}] needs the type schema [{$type}/schema.php].");
            }

            $typeSchemas[$type] ??= $this->load(dirname($directory).'/schema.php');
            $component = ComponentDefinition::fromLayout($type, basename($directory), $typeSchemas[$type], $this->load($file), $directory);
            $components[$component->key] = $component;
        }

        foreach (glob($this->path.'/*/*/schema.php') ?: [] as $file) {
            $component = ComponentDefinition::fromSchema(basename(dirname($file, 2)), basename(dirname($file)), $this->load($file), dirname($file));
            $components[$component->key] = $component;
        }

        uasort($components, function (ComponentDefinition $a, ComponentDefinition $b): int {
            $order = function (ComponentDefinition $component): int {
                $position = array_search($component->category, self::CATEGORIES, true);

                return $position === false ? PHP_INT_MAX : $position;
            };

            return [$order($a), $a->key] <=> [$order($b), $b->key];
        });

        return $components;
    }

    /**
     * @return array<string, mixed>
     */
    private function load(string $file): array
    {
        $schema = require $file;

        if (! is_array($schema)) {
            throw new InvalidArgumentException("Component file [{$file}] must return an array.");
        }

        return $schema;
    }
}
