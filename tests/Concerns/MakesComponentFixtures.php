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
     * Writes `{category}/{name}` with `$schema` (an array, or raw PHP source
     * for broken schemas) and `$view`; returns the folder.
     *
     * @param  array<string, mixed>|string  $schema
     */
    protected function makeComponent(string $key, array|string $schema = [], ?string $view = null): string
    {
        [$category, $name] = explode('.', $key);
        $folder = "{$this->componentFixturesPath}/{$category}/{$name}";

        File::ensureDirectoryExists($folder);
        File::put("{$folder}/schema.php", is_string($schema) ? $schema : '<?php return '.var_export($schema + self::validSchema(), true).';');
        File::put("{$folder}/view.blade.php", $view ?? '<h1 class="text-(--b-heading)">{{ $data[\'title\'] }}</h1>');

        return $folder;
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
            'label' => 'components.items.hero_centered',
            'tags' => ['text'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected static function validSchema(): array
    {
        return [
            'label' => 'components.items.hero_centered',
            'tags' => ['text'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'default' => 'components.samples.hero_title'],
            ],
            'colors' => ['background' => 'bg', 'heading' => 'text'],
        ];
    }
}
