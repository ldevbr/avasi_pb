<?php

namespace App\PageBuilder;

use InvalidArgumentException;

/**
 * One component of the catalog, read from its `schema.php`:
 *
 * - `label`, `tags`: translation keys (`components.items.*`, `components.tags.*`);
 * - `fields`: name => field (see BlockData::FIELD_TYPES), labels are
 *   translation keys and string defaults are translated when used;
 * - `elements`: optional parts switched on/off, with the fields they show;
 * - `colors`: color slot => default theme token (see BlockData::COLOR_SLOTS);
 * - `spacing`: default vertical spacing (sm, md, lg);
 * - `status`: optional, `review` keeps a generated component out of the
 *   store until someone approves it (removes the line).
 *
 * A layout (`{type}/{layout}/layout.php`) is built by `fromLayout()`: the
 * fields come from the type schema (`{type}/schema.php`) and the layout
 * only adds its label, description, tags, the fields and elements it shows
 * (`uses`) and new defaults. A folder with its own `schema.php` is the old
 * format (`fromSchema()`, `legacy`): it still renders, outside the store.
 *
 * The folder may also hold `thumbnail.webp` and `thumbnail-mobile.webp`,
 * screenshots used by the store instead of a live preview.
 */
final readonly class ComponentDefinition
{
    public const string STATUS_PUBLISHED = 'published';

    public const string STATUS_REVIEW = 'review';

    /**
     * Thumbnail file name per device.
     *
     * @var array<string, string>
     */
    public const array THUMBNAILS = ['desktop' => 'thumbnail.webp', 'mobile' => 'thumbnail-mobile.webp'];

    /**
     * @param  list<string>  $tags
     * @param  array<string, array<string, mixed>>  $fields
     * @param  array<string, array{label: string, default: bool, fields: list<string>}>  $elements
     * @param  array<string, string>  $colors
     * @param  array<string, string>  $thumbnails  device => absolute file path
     * @param  list<string>|null  $uses  fields and elements the layout shows; null = all
     */
    public function __construct(
        public string $key,
        public string $category,
        public string $name,
        public string $labelKey,
        public array $tags,
        public array $fields,
        public array $elements,
        public array $colors,
        public string $spacing,
        public string $status = self::STATUS_PUBLISHED,
        public array $thumbnails = [],
        public bool $legacy = false,
        public ?string $descriptionKey = null,
        public ?array $uses = null,
    ) {}

    /**
     * A component in the old format: one folder with its own schema.
     *
     * @param  array<string, mixed>  $schema
     * @param  string|null  $directory  the component folder, to find its thumbnails
     */
    public static function fromSchema(string $category, string $name, array $schema, ?string $directory = null): self
    {
        return self::build($category, $name, $schema, $directory, legacy: true);
    }

    /**
     * A layout of `$type`: the type schema's fields with the layout's label,
     * description, tags, `uses` and default overrides (element defaults,
     * color tokens of the type's slots, spacing, status).
     *
     * @param  array<string, mixed>  $typeSchema
     * @param  array<string, mixed>  $layoutMeta
     * @param  string|null  $directory  the layout folder, to find its thumbnails
     */
    public static function fromLayout(string $type, string $layout, array $typeSchema, array $layoutMeta, ?string $directory = null): self
    {
        $key = "{$type}.{$layout}";

        if (array_key_exists('fields', $layoutMeta)) {
            throw new InvalidArgumentException("Layout [{$key}] cannot declare fields: add them to the type schema.");
        }

        if (! is_string($layoutMeta['label'] ?? null)) {
            throw new InvalidArgumentException("Layout [{$key}] needs a label.");
        }

        $elements = is_array($typeSchema['elements'] ?? null) ? $typeSchema['elements'] : [];

        foreach ($layoutMeta['elements'] ?? [] as $element => $default) {
            if (! isset($elements[$element])) {
                throw new InvalidArgumentException("Layout [{$key}] sets the default of an unknown element [{$element}].");
            }

            $elements[$element]['default'] = (bool) $default;
        }

        $colors = is_array($typeSchema['colors'] ?? null) ? $typeSchema['colors'] : [];

        foreach ($layoutMeta['colors'] ?? [] as $slot => $token) {
            if (! array_key_exists($slot, $colors)) {
                throw new InvalidArgumentException("Layout [{$key}] sets the color of a slot the type lacks [{$slot}].");
            }

            $colors[$slot] = $token;
        }

        $uses = null;

        if (array_key_exists('uses', $layoutMeta)) {
            $uses = array_values((array) $layoutMeta['uses']);
            $known = [...array_keys((array) ($typeSchema['fields'] ?? [])), ...array_keys($elements)];

            foreach ($uses as $name) {
                if (! in_array($name, $known, true)) {
                    throw new InvalidArgumentException("Layout [{$key}] uses an unknown field or element [{$name}].");
                }
            }
        }

        $description = $layoutMeta['description'] ?? null;

        return self::build($type, $layout, [
            'label' => $layoutMeta['label'],
            'tags' => $layoutMeta['tags'] ?? [],
            'fields' => $typeSchema['fields'] ?? null,
            'elements' => $elements,
            'colors' => $colors,
            'spacing' => $layoutMeta['spacing'] ?? $typeSchema['spacing'] ?? null,
            'status' => $layoutMeta['status'] ?? null,
        ], $directory, descriptionKey: is_string($description) ? $description : null, uses: $uses);
    }

    /**
     * @param  array<string, mixed>  $schema
     * @param  list<string>|null  $uses
     */
    private static function build(string $category, string $name, array $schema, ?string $directory, bool $legacy = false, ?string $descriptionKey = null, ?array $uses = null): self
    {
        $key = "{$category}.{$name}";

        if (! is_string($schema['label'] ?? null) || ! is_array($schema['fields'] ?? null)) {
            throw new InvalidArgumentException("Component [{$key}] needs a label and fields.");
        }

        foreach ($schema['fields'] as $field => $definition) {
            BlockData::assertValidField("{$key}.{$field}", $definition);
        }

        $elements = [];

        foreach ($schema['elements'] ?? [] as $element => $definition) {
            $elements[$element] = [
                'label' => (string) $definition['label'],
                'default' => (bool) ($definition['default'] ?? true),
                'fields' => array_values($definition['fields'] ?? []),
            ];
        }

        $colors = [];

        foreach ($schema['colors'] ?? [] as $slot => $token) {
            if (! in_array($slot, BlockData::COLOR_SLOTS, true) || ! array_key_exists($token, Theme::DEFAULT_COLORS)) {
                throw new InvalidArgumentException("Component [{$key}] has an invalid color slot [{$slot}].");
            }

            $colors[$slot] = $token;
        }

        $status = $schema['status'] ?? self::STATUS_PUBLISHED;

        if (! in_array($status, [self::STATUS_PUBLISHED, self::STATUS_REVIEW], true)) {
            throw new InvalidArgumentException("Component [{$key}] has an invalid status.");
        }

        $thumbnails = [];

        foreach (self::THUMBNAILS as $device => $file) {
            if ($directory !== null && is_file("{$directory}/{$file}")) {
                $thumbnails[$device] = "{$directory}/{$file}";
            }
        }

        return new self(
            key: $key,
            category: $category,
            name: $name,
            labelKey: $schema['label'],
            tags: array_values($schema['tags'] ?? []),
            fields: $schema['fields'],
            elements: $elements,
            colors: $colors,
            spacing: in_array($schema['spacing'] ?? null, BlockData::SPACINGS, true) ? $schema['spacing'] : 'md',
            status: $status,
            thumbnails: $thumbnails,
            legacy: $legacy,
            descriptionKey: $descriptionKey,
            uses: $uses,
        );
    }

    public function isInReview(): bool
    {
        return $this->status === self::STATUS_REVIEW;
    }

    /**
     * URL of the store thumbnail (versioned by the file date), or null when
     * the component has no screenshot yet.
     */
    public function thumbnailUrl(string $device = 'desktop'): ?string
    {
        $path = $this->thumbnails[$device] ?? null;

        return $path === null ? null : route('components.thumbnail', [
            'component' => $this->key,
            'device' => $device,
            'v' => filemtime($path) ?: null,
        ]);
    }

    public function label(): string
    {
        return __($this->labelKey);
    }

    /**
     * What the layout is good for, or null when it has no description.
     */
    public function description(): ?string
    {
        return $this->descriptionKey === null ? null : __($this->descriptionKey);
    }

    /**
     * Whether the layout shows the field `$name` (every field when it does
     * not declare `uses`).
     */
    public function usesField(string $name): bool
    {
        return $this->uses === null || in_array($name, $this->uses, true);
    }

    /**
     * Whether the layout shows the on/off element `$element`.
     */
    public function usesElement(string $element): bool
    {
        return $this->uses === null || in_array($element, $this->uses, true);
    }

    public function categoryLabel(): string
    {
        return __('components.categories.'.$this->category);
    }

    /**
     * @return list<string>
     */
    public function tagLabels(): array
    {
        return array_map(fn (string $tag): string => __('components.tags.'.$tag), $this->tags);
    }

    public function view(): string
    {
        return "page-builder.components.{$this->category}.{$this->name}.view";
    }
}
