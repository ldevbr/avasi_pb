<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuItem;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\SampleContent;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuditComponentsSiteCommandTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_builds_a_site_with_menus_and_images_that_fill_every_block_field(): void
    {
        Storage::fake('s3-public');

        $this->artisan('components:audit-site')->assertSuccessful();
        $this->artisan('components:audit-site')->assertSuccessful();

        $site = SampleContent::site();
        $menus = Menu::withoutGlobalScopes()->where('site_id', $site->id)->orderBy('id')->pluck('id')->all();
        $this->assertCount(6, $menus);
        $this->assertSame(7, MenuItem::withoutGlobalScopes()->where('menu_id', $menus[0])->count());
        foreach (SampleContent::IMAGES as $files) {
            foreach (array_keys($files) as $file) {
                Storage::disk('s3-public')->assertExists(SampleContent::imagePath($site, $file));
            }
        }

        $block = (new SampleContent($site))->block(app(ComponentRegistry::class)->get('navigation.simple'));
        $this->assertSame([$site->name, $menus[0]], [$block['data']['brand'], $block['data']['menu']]);
        $this->assertStringStartsWith(SampleContent::imagePath($site, 'logo-'), $block['data']['logo']['path']);
        $this->assertNotContains(false, $block['elements']);
    }

    public function test_refuses_to_run_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('components:audit-site')->assertFailed();
        $this->assertNull(SampleContent::site());
    }
}
