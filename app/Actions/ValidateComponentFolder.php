<?php

namespace App\Actions;

use App\Models\Site;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentDefinition;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\PageRenderer;
use App\PageBuilder\RenderContext;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Lang;
use ParseError;
use Throwable;

/**
 * Checks one component folder the way the platform will use it: it sits in
 * `{components}/{category}/{name}`, the schema loads (a layout folder with
 * `layout.php` loads with its type schema), every translation key
 * exists in all locales, the Blade view compiles, has nothing unsafe and
 * renders with the default content. Used by `components:validate`, mainly
 * on the folders written by the component operator.
 */
class ValidateComponentFolder
{
    /**
     * @var list<string>
     */
    public const array LOCALES = ['pt_BR', 'en', 'es'];

    /**
     * What a component view may never contain, by problem name: scripts,
     * unescaped output, inline handlers, `javascript:` links, frames and
     * hard-coded external URLs (content comes from fields and the theme).
     *
     * @var array<string, string>
     */
    private const array UNSAFE = [
        'script' => '/<script\b/i',
        'raw_output' => '/\{!!/',
        'inline_handler' => '/\son[a-z]+\s*=/i',
        'javascript_url' => '/javascript:/i',
        'iframe' => '/<iframe\b/i',
        'external_url' => '/\b(?:src|href|srcset|poster|action)\s*=\s*["\']?\s*(?:https?:)?\/\//i',
    ];

    public function __construct(
        private readonly ComponentRegistry $registry,
        private readonly PageRenderer $renderer,
    ) {}

    /**
     * The problems found, as readable messages; empty when the folder is a
     * valid component.
     *
     * @return list<string>
     */
    public function handle(string $directory): array
    {
        $directory = rtrim($directory, '/');
        $category = basename(dirname($directory));
        $name = basename($directory);

        if (realpath(dirname($directory, 2)) !== realpath($this->registry->path())) {
            return [__('components.commands.errors.outside_root', ['root' => $this->registry->path()])];
        }

        if (preg_match('/^[a-z0-9-]+$/', $category) !== 1 || preg_match('/^[a-z0-9-]+$/', $name) !== 1) {
            return [__('components.commands.errors.invalid_name')];
        }

        if (! in_array($category, ComponentRegistry::CATEGORIES, true)) {
            return [__('components.commands.errors.unknown_category', ['category' => $category])];
        }

        $component = $this->loadDefinition($directory, $category, $name, $errors);

        if ($component === null) {
            return $errors;
        }

        $errors = $this->missingTranslations($component);
        $view = "{$directory}/view.blade.php";

        if (! is_file($view)) {
            return [...$errors, __('components.commands.errors.missing_view')];
        }

        $source = (string) file_get_contents($view);

        try {
            token_get_all(Blade::compileString($source), TOKEN_PARSE);
        } catch (ParseError $exception) {
            return [...$errors, __('components.commands.errors.blade_syntax', ['message' => $exception->getMessage()])];
        }

        foreach (self::UNSAFE as $problem => $pattern) {
            if (preg_match($pattern, $source) === 1) {
                $errors[] = __('components.commands.errors.unsafe', ['what' => __("components.commands.unsafe.{$problem}")]);
            }
        }

        if ($errors !== []) {
            return $errors;
        }

        try {
            $site = new Site(['name' => $component->key]);
            $this->renderer->renderBlock($component, BlockData::create($component), new RenderContext($site));
        } catch (Throwable $exception) {
            return [__('components.commands.errors.render_failed', ['message' => $exception->getMessage()])];
        }

        return [];
    }

    /**
     * @param  list<string>|null  $errors
     */
    private function loadDefinition(string $directory, string $category, string $name, ?array &$errors): ?ComponentDefinition
    {
        $isLayout = is_file("{$directory}/layout.php");

        if ($isLayout && ! is_file(dirname($directory).'/schema.php')) {
            $errors = [__('components.commands.errors.missing_type_schema')];

            return null;
        }

        $schema = $this->loadFile($isLayout ? dirname($directory).'/schema.php' : "{$directory}/schema.php", $errors);
        $layout = $isLayout && $schema !== null ? $this->loadFile("{$directory}/layout.php", $errors) : null;

        if ($schema === null || ($isLayout && $layout === null)) {
            return null;
        }

        try {
            return $isLayout
                ? ComponentDefinition::fromLayout($category, $name, $schema, $layout, $directory)
                : ComponentDefinition::fromSchema($category, $name, $schema, $directory);
        } catch (Throwable $exception) {
            $errors = [__('components.commands.errors.invalid_schema', ['message' => $exception->getMessage()])];

            return null;
        }
    }

    /**
     * @param  list<string>|null  $errors
     * @return array<string, mixed>|null
     */
    private function loadFile(string $file, ?array &$errors): ?array
    {
        if (! is_file($file)) {
            $errors = [__('components.commands.errors.missing_schema')];

            return null;
        }

        try {
            $schema = require $file;
        } catch (Throwable $exception) {
            $errors = [__('components.commands.errors.schema_failed', ['message' => $exception->getMessage()])];

            return null;
        }

        if (! is_array($schema)) {
            $errors = [__('components.commands.errors.schema_not_array')];

            return null;
        }

        return $schema;
    }

    /**
     * @return list<string>
     */
    private function missingTranslations(ComponentDefinition $component): array
    {
        $keys = [$component->labelKey, ...array_map(fn (string $tag): string => "components.tags.{$tag}", $component->tags)];

        if ($component->descriptionKey !== null) {
            $keys[] = $component->descriptionKey;
        }

        foreach ($component->elements as $element) {
            $keys[] = $element['label'];
        }

        array_push($keys, ...$this->fieldKeys($component->fields));

        $missing = [];

        foreach (array_unique($keys) as $key) {
            foreach (self::LOCALES as $locale) {
                if (! Lang::hasForLocale($key, $locale)) {
                    $missing[] = __('components.commands.errors.missing_translation', ['key' => $key, 'locale' => $locale]);
                }
            }
        }

        return $missing;
    }

    /**
     * Labels, option labels and the string defaults that look like
     * translation keys (literal defaults such as an emoji pass through).
     *
     * @param  array<string, array<string, mixed>>  $fields
     * @return list<string>
     */
    private function fieldKeys(array $fields): array
    {
        $keys = [];

        foreach ($fields as $field) {
            $keys[] = $field['label'];
            array_push($keys, ...array_values($field['options'] ?? []));

            $defaults = match ($field['type']) {
                'text', 'textarea' => [$field['default'] ?? null],
                'button' => [$field['default']['text'] ?? null],
                default => [],
            };

            foreach ($defaults as $default) {
                if (is_string($default) && preg_match('/^[a-z][a-z0-9_-]*(\.[a-z0-9_-]+)+$/', $default) === 1) {
                    $keys[] = $default;
                }
            }

            if ($field['type'] === 'repeater') {
                array_push($keys, ...$this->fieldKeys($field['fields']));

                foreach ($field['default'] ?? [] as $item) {
                    foreach ($field['fields'] as $subName => $subField) {
                        $value = $subField['type'] === 'button' ? ($item[$subName]['text'] ?? null) : ($item[$subName] ?? null);

                        if (is_string($value) && in_array($subField['type'], ['text', 'textarea', 'button'], true) && preg_match('/^[a-z][a-z0-9_-]*(\.[a-z0-9_-]+)+$/', $value) === 1) {
                            $keys[] = $value;
                        }
                    }
                }
            }
        }

        return $keys;
    }
}
