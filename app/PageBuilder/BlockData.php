<?php

namespace App\PageBuilder;

use App\Models\Form;
use App\Models\Menu;
use App\Models\Site;
use Closure;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

/**
 * The JSON of one block inside a page version, built from its component
 * schema. `normalize()` keeps only what the schema knows (unknown keys are
 * dropped), `validate()` checks it again on every write.
 *
 * Block shape: id, component, hidden, visibility{desktop, mobile}, spacing,
 * anchor (optional name for `#links`), elements{name: bool},
 * colors{slot: {token}|{hex}}, data{field: value}. Menu and form fields keep
 * only the id; the data lives in the menu or form.
 */
final class BlockData
{
    /**
     * @var list<string>
     */
    public const array FIELD_TYPES = ['text', 'textarea', 'button', 'link', 'image', 'repeater', 'select', 'toggle', 'menu', 'form'];

    /**
     * @var list<string>
     */
    public const array LINK_TYPES = ['none', 'anchor', 'page', 'url'];

    /**
     * @var list<string>
     */
    public const array SPACINGS = ['sm', 'md', 'lg'];

    /**
     * Color slots a component may declare; each becomes `--b-{slot}`.
     *
     * @var list<string>
     */
    public const array COLOR_SLOTS = ['background', 'heading', 'text', 'surface', 'accent', 'button_bg', 'button_text'];

    /**
     * Throws when a schema field is malformed, so a broken component fails
     * loudly when the catalog loads.
     */
    public static function assertValidField(string $path, mixed $field): void
    {
        if (! is_array($field) || ! in_array($field['type'] ?? null, self::FIELD_TYPES, true) || ! is_string($field['label'] ?? null)) {
            throw new InvalidArgumentException("Component field [{$path}] needs a known type and a label.");
        }

        if ($field['type'] === 'repeater') {
            if (! is_array($field['fields'] ?? null) || $field['fields'] === []) {
                throw new InvalidArgumentException("Repeater [{$path}] needs fields.");
            }

            foreach ($field['fields'] as $name => $subField) {
                self::assertValidField("{$path}.{$name}", $subField);
            }
        }

        if ($field['type'] === 'select' && (! is_array($field['options'] ?? null) || $field['options'] === [])) {
            throw new InvalidArgumentException("Select [{$path}] needs options.");
        }
    }

    /**
     * A new block of `$component` with its default content. With `$site`,
     * it starts with the site's name as brand and its menus in the menu
     * fields: the first menu in navigation blocks, the next ones (footer and
     * extra menus) in other blocks.
     *
     * @return array<string, mixed>
     */
    public static function create(ComponentDefinition $component, ?Site $site = null): array
    {
        $data = self::defaults($component->fields);

        if ($site !== null) {
            $menuIds = Menu::withoutGlobalScope(Menu::ACCOUNT_SCOPE)->where('site_id', $site->id)->orderBy('id')->pluck('id')->all();
            $next = $component->category === 'navigation' ? 0 : 1;

            foreach ($component->fields as $name => $field) {
                if ($field['type'] === 'menu') {
                    $data[$name] = $menuIds[$next++] ?? null;
                }
            }

            if (array_key_exists('brand', $data)) {
                $data['brand'] = $site->name;
            }
        }

        return self::normalize($component, [
            'id' => (string) Str::uuid(),
            'data' => $data,
        ]);
    }

    /**
     * Default values of `$fields`; string defaults are translation keys (or
     * literal text, which passes through unchanged).
     *
     * @param  array<string, array<string, mixed>>  $fields
     * @return array<string, mixed>
     */
    public static function defaults(array $fields): array
    {
        $data = [];

        foreach ($fields as $name => $field) {
            $data[$name] = self::translatedDefault($field, $field['default'] ?? null);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $block
     * @return array<string, mixed>
     */
    public static function normalize(ComponentDefinition $component, array $block): array
    {
        $givenData = is_array($block['data'] ?? null) ? $block['data'] : [];
        $data = [];

        foreach ($component->fields as $name => $field) {
            $data[$name] = array_key_exists($name, $givenData)
                ? self::normalizeValue($field, $givenData[$name])
                : self::normalizeValue($field, self::translatedDefault($field, $field['default'] ?? null));
        }

        $elements = [];

        foreach ($component->elements as $name => $element) {
            $elements[$name] = (bool) ($block['elements'][$name] ?? $element['default']);
        }

        $colors = [];

        foreach (array_keys($component->colors) as $slot) {
            $color = self::normalizeColor($block['colors'][$slot] ?? null);

            if ($color !== null) {
                $colors[$slot] = $color;
            }
        }

        $id = $block['id'] ?? null;

        return [
            'id' => is_string($id) && preg_match('/^[A-Za-z0-9-]{1,64}$/', $id) === 1 ? $id : (string) Str::uuid(),
            'component' => $component->key,
            'hidden' => (bool) ($block['hidden'] ?? false),
            'visibility' => [
                'desktop' => (bool) ($block['visibility']['desktop'] ?? true),
                'mobile' => (bool) ($block['visibility']['mobile'] ?? true),
            ],
            'spacing' => in_array($block['spacing'] ?? null, self::SPACINGS, true) ? $block['spacing'] : $component->spacing,
            'anchor' => self::normalizeAnchor($block['anchor'] ?? null),
            'elements' => $elements,
            'colors' => $colors,
            'data' => $data,
        ];
    }

    /**
     * Normalizes and validates a block written by the customer.
     *
     * @param  array<string, mixed>  $block
     * @return array<string, mixed>
     */
    public static function validate(ComponentDefinition $component, array $block, Site $site): array
    {
        $normalized = self::normalize($component, $block);
        $rules = [];

        foreach ($component->fields as $name => $field) {
            $rules += self::fieldRules($field, "data.{$name}", $site, $normalized);
        }

        Validator::make($normalized, $rules)->validate();

        return $normalized;
    }

    /**
     * CSS variables of the block's color slots: the chosen theme token, a
     * custom hex, or the component default. Values come only from
     * validated tokens and hex codes.
     *
     * @param  array<string, mixed>  $block
     */
    public static function cssVariables(ComponentDefinition $component, array $block): string
    {
        $variables = [];

        foreach ($component->colors as $slot => $defaultToken) {
            $color = $block['colors'][$slot] ?? null;

            $value = match (true) {
                isset($color['hex']) => $color['hex'],
                isset($color['token']) => 'rgb(var(--c-'.$color['token'].'))',
                default => 'rgb(var(--c-'.$defaultToken.'))',
            };

            $variables[] = '--b-'.str_replace('_', '-', $slot).': '.$value;
        }

        return implode('; ', $variables);
    }

    /**
     * Lowercase anchor name (letters, digits, hyphens), or null.
     */
    public static function normalizeAnchor(mixed $anchor): ?string
    {
        if (! is_string($anchor)) {
            return null;
        }

        $anchor = Str::slug(ltrim($anchor, '#'));

        return $anchor === '' ? null : Str::substr($anchor, 0, 40);
    }

    /**
     * `{token}` with a theme token or `{hex}` with `#RRGGBB`, else null.
     *
     * @return array{token: string}|array{hex: string}|null
     */
    public static function normalizeColor(mixed $color): ?array
    {
        if (! is_array($color)) {
            return null;
        }

        if (is_string($color['token'] ?? null) && array_key_exists($color['token'], Theme::DEFAULT_COLORS)) {
            return ['token' => $color['token']];
        }

        $hex = Theme::normalizeHex($color['hex'] ?? null);

        return $hex === null ? null : ['hex' => $hex];
    }

    /**
     * @return array{type: string, target: int|string|null, new_tab: bool}
     */
    public static function normalizeLink(mixed $link): array
    {
        $link = is_array($link) ? $link : [];
        $type = in_array($link['type'] ?? null, self::LINK_TYPES, true) ? $link['type'] : 'none';
        $target = $link['target'] ?? null;

        $target = match ($type) {
            'page' => is_numeric($target) ? (int) $target : null,
            'anchor', 'url' => is_scalar($target) && trim((string) $target) !== '' ? trim((string) $target) : null,
            default => null,
        };

        return ['type' => $type, 'target' => $target, 'new_tab' => (bool) ($link['new_tab'] ?? false)];
    }

    /**
     * Absolute http(s) URLs, `mailto:`, `tel:` and site-relative paths.
     * Anything else (`javascript:`, `data:`...) is refused.
     */
    public static function isSafeUrl(string $url): bool
    {
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return true;
        }

        if (preg_match('/^(mailto|tel):[^\s<>"]+$/i', $url) === 1) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) && filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Whether `$path` is an image uploaded to a site of the same account as
     * `$site` (saved blocks travel between the account's sites).
     */
    public static function isImageOfAccount(string $path, Site $site): bool
    {
        if (str_contains($path, '..') || preg_match('#^sites/(\d+)/images/[^/]+$#', $path, $matches) !== 1) {
            return false;
        }

        return (int) $matches[1] === $site->id
            || Site::withoutGlobalScope(Site::ACCOUNT_SCOPE)->where('account_id', $site->account_id)->whereKey((int) $matches[1])->exists();
    }

    /**
     * Folder (on the public disk) where the images of `$site` are stored.
     */
    public static function imageDirectory(Site $site): string
    {
        return "sites/{$site->id}/images";
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private static function translatedDefault(array $field, mixed $default): mixed
    {
        return match ($field['type']) {
            'text', 'textarea' => is_string($default) ? __($default) : null,
            'button' => [
                'text' => is_string($default['text'] ?? null) ? __($default['text']) : null,
                'link' => $default['link'] ?? null,
            ],
            'repeater' => array_map(
                fn (mixed $item): array => collect($field['fields'])
                    ->map(fn (array $subField, string $name): mixed => self::translatedDefault($subField, is_array($item) ? ($item[$name] ?? null) : null))
                    ->all(),
                is_array($default) ? array_values($default) : [],
            ),
            default => $default,
        };
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private static function normalizeValue(array $field, mixed $value): mixed
    {
        return match ($field['type']) {
            'text', 'textarea' => is_scalar($value) ? (string) $value : null,
            'button' => [
                'text' => is_array($value) && is_scalar($value['text'] ?? null) ? (string) $value['text'] : null,
                'link' => self::normalizeLink(is_array($value) ? ($value['link'] ?? null) : null),
            ],
            'link' => self::normalizeLink($value),
            'image' => self::normalizeImage($value),
            'repeater' => array_values(array_map(
                fn (mixed $item): array => collect($field['fields'])
                    ->map(fn (array $subField, string $name): mixed => self::normalizeValue($subField, is_array($item) ? ($item[$name] ?? null) : null))
                    ->all(),
                array_slice(array_values(array_filter(is_array($value) ? $value : [], 'is_array')), 0, (int) ($field['max'] ?? 12)),
            )),
            'select' => is_scalar($value) && array_key_exists((string) $value, $field['options'])
                ? (string) $value
                : (string) ($field['default'] ?? array_key_first($field['options'])),
            'toggle' => (bool) $value,
            'menu', 'form' => is_numeric($value) ? (int) $value : null,
        };
    }

    /**
     * @return array{path: string|null, alt: string|null}
     */
    private static function normalizeImage(mixed $value): array
    {
        if (is_string($value)) {
            $value = ['path' => $value];
        }

        $path = is_array($value) ? ($value['path'] ?? null) : null;

        if (is_array($path)) {
            $path = Arr::first($path);
        }

        return [
            'path' => is_string($path) && $path !== '' ? $path : null,
            'alt' => is_array($value) && is_scalar($value['alt'] ?? null) ? (string) $value['alt'] : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $field
     * @param  array<string, mixed>  $block
     * @return array<string, mixed>
     */
    private static function fieldRules(array $field, string $path, Site $site, array $block): array
    {
        return match ($field['type']) {
            'text', 'textarea' => [$path => [
                ($field['required'] ?? false) ? 'required' : 'nullable',
                'string',
                'max:'.($field['max'] ?? ($field['type'] === 'text' ? 255 : 2000)),
            ]],
            'button' => [
                "{$path}.text" => ['nullable', 'string', 'max:'.($field['max'] ?? 60)],
                ...self::linkRules("{$path}.link", $site, $block),
            ],
            'link' => self::linkRules($path, $site, $block),
            'image' => [
                "{$path}.path" => ['nullable', 'string', 'max:255', function (string $attribute, mixed $value, Closure $fail) use ($site): void {
                    if (is_string($value) && ! self::isImageOfAccount($value, $site)) {
                        $fail(__('components.validation.image'));
                    }
                }],
                "{$path}.alt" => ['nullable', 'string', 'max:150'],
            ],
            'repeater' => array_merge(
                [$path => ['array', 'min:'.($field['min'] ?? 0), 'max:'.($field['max'] ?? 12)]],
                ...array_map(
                    fn (string $name): array => self::fieldRules($field['fields'][$name], "{$path}.*.{$name}", $site, $block),
                    array_keys($field['fields']),
                ),
            ),
            'select' => [$path => [Rule::in(array_map('strval', array_keys($field['options'])))]],
            'toggle' => [$path => ['boolean']],
            'menu' => [$path => ['nullable', function (string $attribute, mixed $value, Closure $fail) use ($site): void {
                if ($value !== null && ! Menu::withoutGlobalScope(Menu::ACCOUNT_SCOPE)->where('site_id', $site->id)->whereKey($value)->exists()) {
                    $fail(__('components.validation.menu'));
                }
            }]],
            'form' => [$path => ['nullable', function (string $attribute, mixed $value, Closure $fail) use ($site): void {
                if ($value !== null && ! Form::withoutGlobalScope(Form::ACCOUNT_SCOPE)->where('site_id', $site->id)->whereKey($value)->exists()) {
                    $fail(__('components.validation.form'));
                }
            }]],
        };
    }

    /**
     * @param  array<string, mixed>  $block
     * @return array<string, mixed>
     */
    private static function linkRules(string $path, Site $site, array $block): array
    {
        return [
            "{$path}.type" => [Rule::in(self::LINK_TYPES)],
            "{$path}.target" => [function (string $attribute, mixed $value, Closure $fail) use ($site, $block): void {
                $type = Arr::get($block, substr($attribute, 0, -strlen('.target')).'.type');

                $valid = match ($type) {
                    'url' => is_string($value) && self::isSafeUrl($value),
                    'page' => is_int($value) && $site->pages()->whereKey($value)->exists(),
                    'anchor' => is_string($value) && preg_match('/^[A-Za-z0-9-]{1,64}$/', $value) === 1,
                    default => true,
                };

                if (! $valid) {
                    $fail(__('components.validation.link'));
                }
            }],
        ];
    }
}
