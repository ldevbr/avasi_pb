<?php

namespace App\PageBuilder;

use InvalidArgumentException;

/**
 * Turns a block of the old catalog (one component per folder, thousands of
 * them) into a block of a layout of the same type: picks the layout, renames
 * the known fields and copies every value that fits the type schema. Works
 * on the block alone (key and data), so it also handles keys whose folders
 * were already removed.
 */
final class LegacyBlockMapper
{
    /**
     * Layout that replaces each hand-made component.
     *
     * @var array<string, string>
     */
    public const array SUCCESSORS = [
        'navigation.simple' => 'navigation.bar',
        'hero.centered' => 'hero.center',
        'hero.image-right' => 'hero.split-right',
        'hero.image-left' => 'hero.split-left',
        'benefits.columns' => 'benefits.cards',
        'testimonials.grid' => 'testimonials.cards',
        'social-proof.logos' => 'social-proof.logo-row',
        'pricing.plans' => 'pricing.cards',
        'faq.accordion' => 'faq.accordion-list',
        'cta.banner' => 'cta.band',
        'footer.simple' => 'footer.standard',
        'form.simple' => 'form.card',
    ];

    /**
     * Fields (and elements) of hand-made components whose name changed in
     * the type schema: old name => new name.
     *
     * @var array<string, array<string, string>>
     */
    public const array RENAMES = [
        'benefits.columns' => ['items' => 'benefits'],
        'cta.banner' => ['text' => 'subtitle'],
        'footer.simple' => ['text' => 'subtitle'],
        'faq.accordion' => ['items' => 'questions'],
        'testimonials.grid' => ['items' => 'testimonials'],
    ];

    /**
     * Layout of a generated component when no rule of the type matches.
     *
     * @var array<string, string>
     */
    public const array DEFAULT_LAYOUTS = [
        'navigation' => 'navigation.bar',
        'hero' => 'hero.center',
        'benefits' => 'benefits.cards',
        'social-proof' => 'social-proof.logo-row',
        'testimonials' => 'testimonials.cards',
        'pricing' => 'pricing.cards',
        'faq' => 'faq.accordion-list',
        'cta' => 'cta.band',
        'form' => 'form.card',
        'footer' => 'footer.standard',
    ];

    public function __construct(private readonly ComponentRegistry $registry) {}

    /**
     * Whether the block's component is not a layout of the catalog.
     *
     * @param  array<string, mixed>  $block
     */
    public function needsMigration(array $block): bool
    {
        return ! isset($this->registry->allIncludingReview()[(string) ($block['component'] ?? '')]);
    }

    /**
     * Layout that replaces the block's component, or null when its type is
     * unknown.
     *
     * @param  array<string, mixed>  $block
     */
    public function targetKey(array $block): ?string
    {
        $key = (string) ($block['component'] ?? '');

        if (isset(self::SUCCESSORS[$key])) {
            return self::SUCCESSORS[$key];
        }

        $type = str_contains($key, '.') ? strstr($key, '.', true) : '';
        $data = is_array($block['data'] ?? null) ? $block['data'] : [];

        $target = match ($type) {
            'hero' => match (true) {
                self::hasImage($data['background'] ?? null) => 'hero.background',
                self::hasImage($data['image'] ?? null) => 'hero.split-right',
                default => null,
            },
            'social-proof' => self::hasItems($data['stats'] ?? null) ? 'social-proof.stats' : null,
            'cta' => match (true) {
                self::hasImage($data['background'] ?? null) => 'cta.background',
                self::hasImage($data['image'] ?? null) => 'cta.split-image',
                default => null,
            },
            'footer' => is_numeric($data['menu_2'] ?? null) ? 'footer.columns' : null,
            default => null,
        };

        return $target ?? self::DEFAULT_LAYOUTS[$type] ?? null;
    }

    /**
     * The block rebuilt on its target layout (call only when `targetKey()`
     * is not null), and the names of the filled fields that did not fit.
     * Emptied optional fields stay empty; an emptied list keeps the sample
     * items but switches its element off.
     *
     * @param  array<string, mixed>  $block
     * @return array{block: array<string, mixed>, target: string, dropped: list<string>}
     */
    public function map(array $block): array
    {
        $key = (string) ($block['component'] ?? '');
        $target = $this->targetKey($block) ?? throw new InvalidArgumentException("No layout for [{$key}].");
        $component = $this->registry->get($target);
        $renames = self::RENAMES[$key] ?? [];

        $data = self::renamed(is_array($block['data'] ?? null) ? $block['data'] : [], $renames);
        $elements = self::renamed(is_array($block['elements'] ?? null) ? $block['elements'] : [], $renames);

        if ($key === 'social-proof.logos' && is_array($data['logos'] ?? null)) {
            $data['logos'] = array_map(fn (mixed $logo): mixed => is_array($logo) ? ['logo' => self::logoWithAlt($logo)] : $logo, $data['logos']);
        }

        if (filled($data['title_end'] ?? null) && str_starts_with($key, 'hero.')) {
            $data['title'] = trim(implode(' ', array_filter([$data['title'] ?? null, $data['title_highlight'] ?? null, $data['title_end']], 'filled')));
            $data['title_highlight'] = null;
            unset($data['title_end']);
        }

        $copied = [];
        $dropped = [];

        foreach ($data as $name => $value) {
            $field = $component->fields[$name] ?? null;

            if ($field !== null && $value === null && self::isNullable($field)) {
                $copied[$name] = null;

                continue;
            }

            if ($field !== null && $field['type'] === 'repeater' && $value === []) {
                $element = self::elementOf($component, (string) $name);

                if ($element !== null) {
                    $elements[$element] = false;
                }

                continue;
            }

            $converted = $field === null ? null : self::convert($field, $value);

            if ($converted !== null) {
                $copied[$name] = $converted;
            } elseif (self::isFilled($value)) {
                $dropped[] = (string) $name;
            }
        }

        $mapped = BlockData::normalize($component, [
            'id' => $block['id'] ?? null,
            'hidden' => $block['hidden'] ?? false,
            'visibility' => $block['visibility'] ?? null,
            'spacing' => $block['spacing'] ?? null,
            'anchor' => $block['anchor'] ?? null,
            'elements' => array_intersect_key($elements, $component->elements),
            'colors' => array_intersect_key(is_array($block['colors'] ?? null) ? $block['colors'] : [], $component->colors),
            'data' => $copied,
        ]);

        return ['block' => $mapped, 'target' => $target, 'dropped' => $dropped];
    }

    /**
     * `$value` shaped for `$field`, or null when it does not fit (or is a
     * blank required text, which then falls back to the default).
     *
     * @param  array<string, mixed>  $field
     */
    private static function convert(array $field, mixed $value): mixed
    {
        return match ($field['type']) {
            'text', 'textarea' => is_string($value) || is_int($value) || is_float($value)
                ? (($field['required'] ?? false) && trim((string) $value) === '' ? null : mb_substr((string) $value, 0, (int) ($field['max'] ?? ($field['type'] === 'text' ? 255 : 2000))))
                : null,
            'button' => is_array($value) && array_key_exists('text', $value) ? $value : null,
            'link' => is_array($value) && array_key_exists('type', $value) ? $value : null,
            'image' => is_array($value) && array_key_exists('path', $value) ? $value : null,
            'menu', 'form' => $value === null || is_numeric($value) ? $value : null,
            'select' => is_scalar($value) && array_key_exists((string) $value, $field['options']) ? (string) $value : null,
            'toggle' => is_bool($value) ? $value : null,
            'repeater' => self::convertItems($field, $value),
            default => null,
        };
    }

    /**
     * Items of a repeater: sub-fields copied by name when they fit, items
     * without a required sub-field dropped, cut to the maximum. Null when no
     * item is left (the default items stand in).
     *
     * @param  array<string, mixed>  $field
     * @return list<array<string, mixed>>|null
     */
    private static function convertItems(array $field, mixed $value): ?array
    {
        if (! is_array($value) || ! array_is_list($value)) {
            return null;
        }

        $items = [];

        foreach ($value as $item) {
            if (! is_array($item)) {
                continue;
            }

            $converted = [];

            foreach ($field['fields'] as $name => $subField) {
                $subValue = array_key_exists($name, $item) ? self::convert($subField, $item[$name]) : null;

                if ($subValue === null && ($subField['required'] ?? false)) {
                    continue 2;
                }

                if ($subValue !== null) {
                    $converted[$name] = $subValue;
                }
            }

            $items[] = $converted;
        }

        $items = array_slice($items, 0, (int) ($field['max'] ?? 12));

        return $items === [] ? null : $items;
    }

    /**
     * @param  array<string, mixed>  $values
     * @param  array<string, string>  $renames
     * @return array<string, mixed>
     */
    private static function renamed(array $values, array $renames): array
    {
        foreach ($renames as $old => $new) {
            if (array_key_exists($old, $values) && ! array_key_exists($new, $values)) {
                $values[$new] = $values[$old];
                unset($values[$old]);
            }
        }

        return $values;
    }

    /**
     * Logo image of an old `logos` item, with the company name as alt text
     * when the image has none.
     *
     * @param  array<string, mixed>  $logo
     * @return array{path: mixed, alt: mixed}
     */
    private static function logoWithAlt(array $logo): array
    {
        $image = is_array($logo['image'] ?? null) ? $logo['image'] : [];
        $alt = $image['alt'] ?? null;

        return [
            'path' => $image['path'] ?? null,
            'alt' => filled($alt) ? $alt : ($logo['name'] ?? null),
        ];
    }

    /**
     * Whether an emptied value of `$field` stays empty (instead of getting
     * the sample default): optional texts, images, links, menus and forms.
     *
     * @param  array<string, mixed>  $field
     */
    private static function isNullable(array $field): bool
    {
        return match ($field['type']) {
            'text', 'textarea' => ! ($field['required'] ?? false),
            'image', 'link', 'menu', 'form' => true,
            default => false,
        };
    }

    /**
     * The on/off element of `$component` that shows the field `$name`.
     */
    private static function elementOf(ComponentDefinition $component, string $name): ?string
    {
        foreach ($component->elements as $element => $definition) {
            if (in_array($name, $definition['fields'], true)) {
                return $element;
            }
        }

        return null;
    }

    private static function hasImage(mixed $value): bool
    {
        return is_array($value) && filled($value['path'] ?? null);
    }

    private static function hasItems(mixed $value): bool
    {
        return is_array($value) && $value !== [];
    }

    /**
     * Whether an old value carries content worth reporting when dropped.
     */
    private static function isFilled(mixed $value): bool
    {
        return match (true) {
            is_array($value) => array_key_exists('path', $value) || array_key_exists('text', $value)
                ? filled($value['path'] ?? null) || filled($value['text'] ?? null)
                : $value !== [],
            default => filled($value),
        };
    }
}
