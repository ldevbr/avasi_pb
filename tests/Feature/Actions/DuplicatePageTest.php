<?php

namespace Tests\Feature\Actions;

use App\Actions\DuplicatePage;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class DuplicatePageTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_copy_gets_the_next_free_path_and_a_marked_title(): void
    {
        $page = $this->pageWith(draft: [$this->makeBlock('hero.centered')], attributes: ['path' => '/oferta', 'title' => 'Oferta']);
        $this->pageWith(site: $page->site, attributes: ['path' => '/oferta-2']);

        $copy = app(DuplicatePage::class)->handle($page);

        $this->assertSame('/oferta-3', $copy->path);
        $this->assertSame('Oferta '.__('pages.copy_suffix'), $copy->title);
        $this->assertFalse($copy->is_home);
        $this->assertSame(['hero.centered'], $this->draftComponents($copy));
    }
}
