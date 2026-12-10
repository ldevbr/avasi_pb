<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\MakesComponentFixtures;
use Tests\TestCase;

class ValidateComponentsCommandTest extends TestCase
{
    use MakesComponentFixtures;

    public function test_the_platform_components_are_valid(): void
    {
        $this->artisan('components:validate')->assertSuccessful();
    }

    public function test_a_component_in_review_passes_when_everything_checks_out(): void
    {
        $this->useComponentFixtures();
        $folder = $this->makeComponent('hero.generated', ['status' => 'review']);

        $this->artisan('components:validate', ['path' => $folder])
            ->expectsOutputToContain('hero.generated')
            ->expectsOutputToContain(__('components.commands.summary', ['valid' => 1, 'invalid' => 0]))
            ->assertSuccessful();
    }

    /**
     * @return array<string, array{0: array<string, mixed>|string, 1: string|null, 2: string, 3: array<string, string>}>
     */
    public static function brokenComponents(): array
    {
        return [
            'apostrophe breaking the schema' => ["<?php return ['label' => 'It's broken'];", null, 'components.commands.errors.schema_failed', ['message' => '']],
            'unknown field type' => [['fields' => ['title' => ['type' => 'video', 'label' => 'components.fields.title']]], null, 'components.commands.errors.invalid_schema', ['message' => '']],
            'missing translation' => [['label' => 'components.items.hero_missing_key'], null, 'components.commands.errors.missing_translation', ['key' => 'components.items.hero_missing_key', 'locale' => 'pt_BR']],
            'view that does not compile' => [[], '<h1>{{ $data[\'title\' }}</h1>', 'components.commands.errors.blade_syntax', ['message' => '']],
            'script in the view' => [[], '<h1>{{ $data[\'title\'] }}</h1><script>alert(1)</script>', 'components.commands.errors.unsafe', ['what' => '']],
            'external image' => [[], '<img src="https://cdn.example.com/a.png" alt="">', 'components.commands.errors.unsafe', ['what' => '']],
            'view that fails to render' => [[], '{{ $data[\'unknown\'][\'text\'] }}', 'components.commands.errors.render_failed', ['message' => '']],
        ];
    }

    /**
     * @param  array<string, mixed>|string  $schema
     * @param  array<string, string>  $replace
     */
    #[DataProvider('brokenComponents')]
    public function test_each_problem_fails_with_a_clear_message(array|string $schema, ?string $view, string $messageKey, array $replace): void
    {
        $this->useComponentFixtures();
        $this->makeComponent('hero.broken', $schema, $view);
        $this->makeComponent('hero.fine');

        $exitCode = Artisan::call('components:validate', ['--json' => true]);
        $results = collect(json_decode(Artisan::output(), true))->keyBy('key');

        $this->assertSame(1, $exitCode);
        $this->assertSame([], $results['hero.fine']['errors']);
        $this->assertNotEmpty($results['hero.broken']['errors']);
        $this->assertStringStartsWith(rtrim(__($messageKey, $replace), '.'), $results['hero.broken']['errors'][0]);
    }

    public function test_folder_outside_the_components_folder_is_refused(): void
    {
        $root = $this->useComponentFixtures();

        $this->artisan('components:validate', ['path' => base_path('app')])
            ->expectsOutputToContain(__('components.commands.errors.outside_root', ['root' => $root]))
            ->assertFailed();
    }

    public function test_empty_category_fails(): void
    {
        $root = $this->useComponentFixtures();
        mkdir("{$root}/faq");

        $this->artisan('components:validate', ['path' => "{$root}/faq"])
            ->expectsOutputToContain(__('components.commands.nothing_found', ['path' => "{$root}/faq"]))
            ->assertFailed();
    }
}
