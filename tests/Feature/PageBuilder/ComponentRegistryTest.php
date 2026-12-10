<?php

namespace Tests\Feature\PageBuilder;

use App\Models\Site;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\PageRenderer;
use App\PageBuilder\RenderContext;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Arr;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ComponentRegistryTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * Component keys read straight from the folders, so a folder without a
     * valid schema still shows up here.
     *
     * @return array<string, array{string}>
     */
    public static function componentKeys(): array
    {
        $keys = [];

        foreach (glob(dirname(__DIR__, 3).'/resources/views/page-builder/components/*/*/schema.php') as $file) {
            $key = basename(dirname($file, 2)).'.'.basename(dirname($file));
            $keys[$key] = [$key];
        }

        return $keys;
    }

    public function test_discovers_every_component_folder_in_category_order(): void
    {
        $registry = app(ComponentRegistry::class);

        $this->assertEqualsCanonicalizing(array_keys(self::componentKeys()), array_keys($registry->all()));
        $this->assertSame('navigation.simple', array_key_first($registry->all()));
        $this->assertSame('footer.simple', array_key_last($registry->all()));
        $this->assertSame(3, $registry->categoryCounts()['hero']);
    }

    #[DataProvider('componentKeys')]
    public function test_component_renders_and_validates_with_its_defaults(string $key): void
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);
        $component = app(ComponentRegistry::class)->get($key);
        $block = BlockData::create($component);

        $validated = BlockData::validate($component, $block, $site);
        $html = app(PageRenderer::class)->renderBlock($component, $validated, RenderContext::forSite($site));

        $this->assertSame($block, $validated);
        $this->assertStringContainsString('data-pb-block="'.$block['id'].'"', $html);
        $this->assertStringNotContainsString('components.samples.', $html);
    }

    #[DataProvider('componentKeys')]
    public function test_every_translation_key_of_the_schema_exists_in_every_locale(string $key): void
    {
        [$category, $name] = explode('.', $key);
        $schema = require resource_path("views/page-builder/components/{$category}/{$name}/schema.php");
        $keys = array_filter(Arr::flatten($schema), fn (mixed $value): bool => is_string($value) && str_starts_with($value, 'components.'));
        $missing = [];

        foreach (['pt_BR', 'en', 'es'] as $locale) {
            foreach ($keys as $translationKey) {
                if (__($translationKey, [], $locale) === $translationKey) {
                    $missing[] = "{$locale}: {$translationKey}";
                }
            }
        }

        $this->assertSame([], $missing);
    }
}
