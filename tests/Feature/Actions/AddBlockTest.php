<?php

namespace Tests\Feature\Actions;

use App\Actions\AddBlock;
use App\Actions\CreateMenu;
use App\Enums\PageVersionStatus;
use App\Models\SavedBlock;
use App\Models\Site;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class AddBlockTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_inserts_after_the_given_block(): void
    {
        $navigation = $this->makeBlock('navigation.simple');
        $page = $this->pageWith(draft: [$navigation, $this->makeBlock('footer.simple')]);

        app(AddBlock::class)->handle($this->variantOf($page), 'hero.centered', $navigation['id']);

        $this->assertSame(['navigation.simple', 'hero.centered', 'footer.simple'], $this->draftComponents($page));
    }

    public function test_appends_when_no_block_is_given(): void
    {
        $page = $this->pageWith(draft: [$this->makeBlock('navigation.simple')]);

        app(AddBlock::class)->handle($this->variantOf($page), 'cta.banner');

        $this->assertSame(['navigation.simple', 'cta.banner'], $this->draftComponents($page));
    }

    public function test_first_change_to_a_published_page_opens_a_draft_from_the_published_blocks(): void
    {
        $page = $this->pageWith(draft: null, published: [$this->makeBlock('navigation.simple')]);

        app(AddBlock::class)->handle($this->variantOf($page), 'cta.banner');

        $variant = $this->variantOf($page);
        $this->assertSame(['navigation.simple', 'cta.banner'], $this->draftComponents($page));
        $this->assertSame(['navigation.simple'], array_column($variant->publishedVersion->blocks, 'component'));
        $this->assertSame(1, $variant->versions()->where('status', PageVersionStatus::Draft)->count());
    }

    public function test_inserts_a_copy_of_a_saved_block_with_a_new_id(): void
    {
        $page = $this->pageWith();
        $savedHero = $this->makeBlock('hero.centered', ['data' => ['title' => 'Título salvo']]);
        $saved = SavedBlock::query()->create(['name' => 'Meu hero', 'component' => 'hero.centered', 'block' => $savedHero]);

        $block = app(AddBlock::class)->handle($this->variantOf($page), 'ignored', saved: $saved);

        $this->assertSame('Título salvo', $block['data']['title']);
        $this->assertNotSame($savedHero['id'], $block['id']);
    }

    public function test_navigation_and_footer_start_with_the_site_name_and_its_menus(): void
    {
        $site = Site::factory()->create(['name' => 'Loja da Ana']);
        $page = $this->pageWith(site: $site);
        $main = app(CreateMenu::class)->handle($site, 'Principal');
        $footer = app(CreateMenu::class)->handle($site, 'Rodapé');

        $navigation = app(AddBlock::class)->handle($this->variantOf($page), 'navigation.simple');
        $bottom = app(AddBlock::class)->handle($this->variantOf($page), 'footer.simple');

        $this->assertSame(['Loja da Ana', $main->id], [$navigation['data']['brand'], $navigation['data']['menu']]);
        $this->assertSame(['Loja da Ana', $footer->id], [$bottom['data']['brand'], $bottom['data']['menu']]);
    }
}
