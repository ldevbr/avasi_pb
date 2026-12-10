<?php

namespace Tests\Feature\Actions;

use App\Actions\RestoreVersion;
use App\Models\PageVersion;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class RestoreVersionTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_brings_an_old_version_back_into_the_draft_without_publishing(): void
    {
        $page = $this->pageWith(draft: null, published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Atual']])]);
        $old = PageVersion::factory()->for($this->variantOf($page), 'variant')->archived()
            ->withBlocks([$this->makeBlock('hero.centered', ['data' => ['title' => 'Antiga']])])->create();

        app(RestoreVersion::class)->handle($old);

        $variant = $this->variantOf($page);
        $this->assertSame('Antiga', $variant->draftVersion->blocks[0]['data']['title']);
        $this->assertSame('Atual', $variant->publishedVersion->blocks[0]['data']['title']);
    }
}
