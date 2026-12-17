<?php

namespace Tests\Feature\PageBuilder;

use App\Actions\CreateForm;
use App\Actions\CreateMenu;
use App\Actions\SaveMenuItems;
use App\Actions\SubmitLead;
use App\Models\Page;
use App\Models\Site;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\PageRenderer;
use App\PageBuilder\RenderContext;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PageRendererTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function site(): Site
    {
        $site = Site::factory()->create(['name' => 'Loja da Ana']);
        app(CurrentAccount::class)->set($site->account);

        return $site;
    }

    private function block(string $key, array $overrides = []): array
    {
        return array_replace_recursive(BlockData::create(app(ComponentRegistry::class)->get($key)), $overrides);
    }

    private function render(Site $site, array $blocks): string
    {
        return app(PageRenderer::class)->renderBlocks($blocks, RenderContext::forSite($site));
    }

    public function test_block_colors_become_css_variables_from_tokens_or_custom_hex(): void
    {
        $block = $this->block('hero.center', ['colors' => ['button_bg' => ['hex' => '#16a34a'], 'heading' => ['token' => 'secondary']]]);

        $html = $this->render($this->site(), [$block]);

        $this->assertStringContainsString('--b-button-bg: #16A34A', $html);
        $this->assertStringContainsString('--b-heading: rgb(var(--c-secondary))', $html);
        $this->assertStringContainsString('--b-background: rgb(var(--c-bg))', $html);
    }

    public function test_hidden_blocks_and_unknown_components_are_skipped(): void
    {
        $hidden = $this->block('hero.center', ['hidden' => true, 'data' => ['title' => 'Oculto']]);
        $unknown = ['id' => 'x1', 'component' => 'removed.component', 'data' => ['title' => 'Sumiu']];
        $visible = $this->block('cta.band', ['data' => ['title' => 'Visível']]);

        $html = $this->render($this->site(), [$hidden, $unknown, $visible]);

        $this->assertStringNotContainsString('Oculto', $html);
        $this->assertStringNotContainsString('Sumiu', $html);
        $this->assertStringContainsString('Visível', $html);
    }

    public function test_unknown_component_is_logged_but_a_hidden_one_is_not(): void
    {
        Log::spy();
        $unknown = ['id' => 'x1', 'component' => 'removed.component', 'data' => ['title' => 'Sumiu']];
        $hiddenUnknown = ['id' => 'x2', 'component' => 'removed.other', 'hidden' => true, 'data' => []];

        $this->render($this->site(), [$unknown, $hiddenUnknown]);

        Log::shouldHaveReceived('warning')->once()->with('page-builder.unknown-component', ['component' => 'removed.component', 'block' => 'x1']);
    }

    public function test_logo_without_a_picture_shows_its_name(): void
    {
        $site = $this->site();
        $logos = ['data' => ['logos' => [['logo' => ['path' => null, 'alt' => 'ACME Ltda']], ['logo' => ['path' => null, 'alt' => null]]]]];

        foreach (['social-proof.logo-row', 'social-proof.logo-grid', 'social-proof.logos-stats'] as $key) {
            $block = $this->block($key, $logos);
            $block['data']['logos'] = $logos['data']['logos'];

            $this->assertStringContainsString('ACME Ltda', $this->render($site, [$block]), $key);
        }
    }

    public function test_mobile_only_and_desktop_only_visibility(): void
    {
        $desktopOnly = $this->block('cta.band', ['visibility' => ['mobile' => false]]);
        $mobileOnly = $this->block('faq.accordion-list', ['visibility' => ['desktop' => false]]);

        $html = $this->render($this->site(), [$desktopOnly, $mobileOnly]);

        $this->assertMatchesRegularExpression('/id="pb-'.$desktopOnly['id'].'"[^>]*max-md:hidden/s', $html);
        $this->assertMatchesRegularExpression('/id="pb-'.$mobileOnly['id'].'"[^>]*md:hidden/s', $html);
    }

    public function test_customer_text_is_escaped(): void
    {
        $block = $this->block('hero.center', ['data' => ['title' => '<img src=x onerror=alert(1)>']]);

        $html = $this->render($this->site(), [$block]);

        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $html);
        $this->assertStringNotContainsString('<img src=x', $html);
    }

    public function test_links_point_to_anchors_pages_and_urls(): void
    {
        $site = $this->site();
        $offer = Page::factory()->for($site)->create(['path' => '/oferta']);
        $home = Page::factory()->for($site)->home()->create(['path' => '/inicio']);
        $faq = $this->block('faq.accordion-list');
        $hero = $this->block('hero.center', ['elements' => ['secondary_button' => true], 'data' => [
            'button' => ['text' => 'Ver oferta', 'link' => ['type' => 'page', 'target' => $offer->id]],
            'secondary_button' => ['text' => 'Dúvidas', 'link' => ['type' => 'anchor', 'target' => $faq['id']]],
        ]]);
        $cta = $this->block('cta.band', ['data' => ['button' => ['text' => 'Início', 'link' => ['type' => 'page', 'target' => $home->id]]]]);

        $html = $this->render($site, [$hero, $faq, $cta]);

        $this->assertStringContainsString('href="/oferta"', $html);
        $this->assertStringContainsString('href="#pb-'.$faq['id'].'"', $html);
        $this->assertStringContainsString('href="/"', $html);
    }

    public function test_document_carries_the_site_theme_and_page_seo(): void
    {
        $site = $this->site();
        $site->themeRecord()->create(['tokens' => ['colors' => ['primary' => '#16A34A']], 'account_id' => $site->account_id]);
        $page = Page::factory()->for($site)->create(['title' => 'Oferta', 'meta_description' => 'Curso de inglês', 'noindex' => true]);

        $html = app(PageRenderer::class)->renderDocument($site->refresh(), $page, [], RenderContext::forSite($site));

        $this->assertStringContainsString('<title>Oferta</title>', $html);
        $this->assertStringContainsString('<meta name="description" content="Curso de inglês">', $html);
        $this->assertStringContainsString('<meta name="robots" content="noindex">', $html);
        $this->assertStringContainsString('--c-primary: 22 163 74;', $html);
        $this->assertStringContainsString('data-button-style="solid"', $html);
    }

    public function test_navigation_renders_the_site_menu_escaped(): void
    {
        $site = $this->site();
        $offer = Page::factory()->for($site)->create(['path' => '/oferta']);
        $menu = app(CreateMenu::class)->handle($site, 'Principal');
        app(SaveMenuItems::class)->handle($menu, [
            ['label' => 'Oferta <b>já</b>', 'link_type' => 'page', 'page_id' => $offer->id],
            ['label' => 'Depoimentos', 'link_type' => 'anchor', 'anchor' => 'depoimentos'],
        ]);

        $html = $this->render($site, [$this->block('navigation.bar', ['data' => ['menu' => $menu->id]])]);

        $this->assertStringContainsString('href="/oferta"', $html);
        $this->assertStringContainsString('href="#depoimentos"', $html);
        $this->assertStringContainsString('Oferta &lt;b&gt;já&lt;/b&gt;', $html);
        $this->assertStringNotContainsString(__('components.samples.menu_2'), $html);
    }

    public function test_navigation_without_menu_items_shows_placeholder_links(): void
    {
        $site = $this->site();
        $empty = app(CreateMenu::class)->handle($site, 'Principal');

        foreach ([null, $empty->id] as $menu) {
            $html = $this->render($site, [$this->block('navigation.bar', ['data' => ['menu' => $menu]])]);

            $this->assertStringContainsString(__('components.samples.menu_1'), $html);
            $this->assertStringContainsString(__('components.samples.menu_4'), $html);
        }
    }

    public function test_image_keeps_the_same_frame_with_or_without_an_uploaded_picture(): void
    {
        Storage::fake('s3-public');
        $site = $this->site();
        $frame = 'class="pb-frame pb-media aspect-[4/3] w-full" data-pb-image="photo"';

        $placeholder = $this->render($site, [$this->block('hero.split-right')]);
        $picture = $this->render($site, [$this->block('hero.split-right', ['data' => ['image' => ['path' => 'sites/1/images/foto.jpg', 'alt' => 'Foto']]])]);

        $this->assertStringContainsString($frame, $placeholder);
        $this->assertStringContainsString('class="pb-placeholder"', $placeholder);
        $this->assertStringContainsString($frame, $picture);
        $this->assertStringContainsString('foto.jpg" alt="Foto"', $picture);
        $this->assertStringNotContainsString('class="pb-placeholder"', $picture);
    }

    public function test_form_block_renders_the_form_fields_with_honeypot_and_script(): void
    {
        $site = $this->site();
        $form = app(CreateForm::class)->handle($site, 'Matrícula');
        $page = Page::factory()->for($site)->create();

        $html = app(PageRenderer::class)->renderDocument($site, $page, [$this->block('form.card', ['data' => ['form' => $form->id]])], RenderContext::forSite($site, page: $page));

        $this->assertStringContainsString('action="/_pb/forms/'.$form->id.'"', $html);
        $this->assertStringContainsString('name="email"', $html);
        $this->assertStringContainsString('name="'.SubmitLead::HONEYPOT.'"', $html);
        $this->assertStringContainsString('pb_utm', $html);
    }
}
