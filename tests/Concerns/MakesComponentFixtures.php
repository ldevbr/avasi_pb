<?php

namespace Tests\Concerns;

use App\PageBuilder\ComponentRegistry;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

/**
 * Component folders written to a temporary components root, so tests never
 * touch `resources/views/page-builder/components`. The root replaces the
 * registry and its views resolve by name like the real ones.
 */
trait MakesComponentFixtures
{
    private ?string $componentFixturesPath = null;

    protected function useComponentFixtures(): string
    {
        $viewsPath = storage_path('framework/testing/components-'.Str::lower(Str::random(8)));
        $this->componentFixturesPath = "{$viewsPath}/page-builder/components";

        File::ensureDirectoryExists($this->componentFixturesPath);
        View::addLocation($viewsPath);
        $this->app->instance(ComponentRegistry::class, new ComponentRegistry($this->componentFixturesPath));

        $this->beforeApplicationDestroyed(fn () => File::deleteDirectory($viewsPath));

        return $this->componentFixturesPath;
    }

    protected function componentFixturesPath(): string
    {
        return (string) $this->componentFixturesPath;
    }

    /**
     * Writes the layout `{type}/{layout}` from a schema in the shape of one
     * component: `fields`, `elements`, `colors` and `spacing` go to the type
     * schema (written when given or when the type has none yet), the rest to
     * `layout.php`. A string is written as the raw `layout.php` (broken
     * files). Returns the layout folder.
     *
     * @param  array<string, mixed>|string  $schema
     */
    protected function makeComponent(string $key, array|string $schema = [], ?string $view = null): string
    {
        [$type] = explode('.', $key);
        $typeKeys = array_flip(['fields', 'elements', 'colors', 'spacing']);
        $typeSchema = is_array($schema) ? array_intersect_key($schema, $typeKeys) : [];

        if ($typeSchema !== [] || ! is_file("{$this->componentFixturesPath}/{$type}/schema.php")) {
            $this->makeType($type, $typeSchema);
        }

        return $this->makeLayout($key, is_string($schema) ? $schema : array_diff_key($schema, $typeKeys), $view);
    }

    /**
     * Writes the type schema `{type}/schema.php` (merged over a valid one);
     * returns the type folder.
     *
     * @param  array<string, mixed>  $schema
     */
    protected function makeType(string $type, array $schema = []): string
    {
        $folder = "{$this->componentFixturesPath}/{$type}";

        File::ensureDirectoryExists($folder);
        File::put("{$folder}/schema.php", '<?php return '.var_export($schema + self::validTypeSchema(), true).';');

        return $folder;
    }

    /**
     * Writes the layout `{type}/{layout}` with `layout.php` (merged over a
     * valid one) and `$view`; the type schema must exist. Returns the folder.
     *
     * @param  array<string, mixed>|string  $meta
     */
    protected function makeLayout(string $key, array|string $meta = [], ?string $view = null): string
    {
        [$type, $layout] = explode('.', $key);
        $folder = "{$this->componentFixturesPath}/{$type}/{$layout}";

        File::ensureDirectoryExists($folder);
        File::put("{$folder}/layout.php", is_string($meta) ? $meta : '<?php return '.var_export($meta + self::validLayoutMeta(), true).';');
        File::put("{$folder}/view.blade.php", $view ?? '<h1 class="text-(--b-heading)">{{ $data[\'title\'] }}</h1>');

        return $folder;
    }

    /**
     * @return array<string, mixed>
     */
    protected static function validTypeSchema(): array
    {
        return [
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'default' => 'components.samples.hero_title'],
                'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'default' => 'components.samples.hero_subtitle'],
            ],
            'elements' => [
                'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
            ],
            'colors' => ['background' => 'bg', 'heading' => 'text'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected static function validLayoutMeta(): array
    {
        return [
            'label' => 'components.items.hero_center',
            'tags' => ['text'],
        ];
    }
}
