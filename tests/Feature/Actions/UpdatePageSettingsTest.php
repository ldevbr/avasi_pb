<?php

namespace Tests\Feature\Actions;

use App\Actions\UpdatePageSettings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class UpdatePageSettingsTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_updates_address_title_and_seo(): void
    {
        $page = $this->pageWith(attributes: ['path' => '/oferta']);

        app(UpdatePageSettings::class)->handle($page, ['path' => 'Oferta Nova', 'title' => 'Oferta do curso', 'meta_description' => 'Aprenda inglês', 'noindex' => true]);

        $page->refresh();
        $this->assertSame('/oferta-nova', $page->path);
        $this->assertSame('Oferta do curso', $page->title);
        $this->assertSame('Aprenda inglês', $page->meta_description);
        $this->assertTrue($page->noindex);
    }

    public function test_keeping_its_own_path_is_allowed_but_another_pages_path_is_not(): void
    {
        $page = $this->pageWith(attributes: ['path' => '/oferta']);
        $this->pageWith(site: $page->site, attributes: ['path' => '/vip']);

        app(UpdatePageSettings::class)->handle($page, ['path' => '/oferta']);

        $this->expectException(ValidationException::class);
        app(UpdatePageSettings::class)->handle($page, ['path' => '/vip']);
    }
}
