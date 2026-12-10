<?php

namespace Tests\Feature\Http\Controllers;

use App\Enums\PageDeliveryMode;
use App\Models\Domain;
use App\Models\PageStat;
use App\Models\Site;
use App\Models\SiteTheme;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

/**
 * Delivery of published page versions by ServeSiteController.
 */
class ServeSitePagesTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    private function siteOn(string $hostname): Site
    {
        $site = Site::factory()->create();
        Domain::factory()->for($site)->active()->primary()->create(['hostname' => $hostname]);

        return $site;
    }

    public function test_home_page_serves_its_published_version_not_the_draft(): void
    {
        $site = $this->siteOn('loja-ana.com.br');
        $this->pageWith(
            draft: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Rascunho secreto']])],
            published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'No ar']])],
            site: $site,
            attributes: ['is_home' => true, 'path' => '/inicio', 'title' => 'Início'],
        );

        $response = $this->get('http://loja-ana.com.br/');

        $response->assertOk();
        $response->assertSee('No ar');
        $response->assertDontSee('Rascunho secreto');
        $response->assertSee('<title>Início</title>', false);
    }

    public function test_pages_are_served_at_their_path_and_the_home_path_redirects_to_root(): void
    {
        $site = $this->siteOn('loja-ana.com.br');
        $this->pageWith(draft: null, published: [], site: $site, attributes: ['is_home' => true, 'path' => '/inicio']);
        $this->pageWith(draft: null, published: [$this->makeBlock('cta.banner', ['data' => ['title' => 'Oferta especial']])], site: $site, attributes: ['path' => '/oferta']);

        $this->get('http://loja-ana.com.br/oferta')->assertOk()->assertSee('Oferta especial');
        $this->get('http://loja-ana.com.br/inicio?utm_source=ig')->assertMovedPermanently()->assertRedirect('http://loja-ana.com.br/?utm_source=ig');
    }

    public function test_unpublished_pages_are_not_served(): void
    {
        $site = $this->siteOn('loja-ana.com.br');
        $this->pageWith(draft: [$this->makeBlock('hero.centered')], site: $site, attributes: ['is_home' => true]);
        $this->pageWith(draft: [$this->makeBlock('hero.centered')], site: $site, attributes: ['path' => '/vip']);

        $this->get('http://loja-ana.com.br/')->assertOk()->assertSee(__('delivery.under_construction'));
        $this->get('http://loja-ana.com.br/vip')->assertNotFound();
    }

    public function test_noindex_pages_say_so_in_header_and_meta(): void
    {
        $site = $this->siteOn('loja-ana.com.br');
        $this->pageWith(draft: null, published: [], site: $site, attributes: ['path' => '/obrigado', 'noindex' => true]);

        $response = $this->get('http://loja-ana.com.br/obrigado');

        $response->assertOk();
        $response->assertHeader('X-Robots-Tag', 'noindex');
        $response->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_theme_changes_reach_published_pages_without_republishing(): void
    {
        $site = $this->siteOn('loja-ana.com.br');
        $this->pageWith(draft: null, published: [$this->makeBlock('cta.banner')], site: $site, attributes: ['is_home' => true]);
        $this->get('http://loja-ana.com.br/')->assertSee('--c-primary: 79 70 229;', false);

        SiteTheme::query()->create(['site_id' => $site->id, 'tokens' => ['colors' => ['primary' => '#16A34A']]]);

        $this->get('http://loja-ana.com.br/')->assertSee('--c-primary: 22 163 74;', false);
    }

    public function test_ab_page_keeps_the_visitor_on_a_variant_and_counts_the_visit(): void
    {
        $this->withoutDefer();
        $site = $this->siteOn('loja-ana.com.br');
        $page = $this->pageWith(draft: null, published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Variante A']])], site: $site, attributes: ['is_home' => true, 'delivery_mode' => PageDeliveryMode::Ab, 'sticky_days' => 30]);
        $variant = $this->variantOf($page);

        $response = $this->get('http://loja-ana.com.br/', ['User-Agent' => 'Mozilla/5.0 (Macintosh)']);

        $response->assertOk()->assertSee('Variante A');
        $response->assertCookie('pb_v_'.$page->id);
        $this->assertSame(1, PageStat::query()->where('page_variant_id', $variant->id)->sole()->visits);

        $this->get('http://loja-ana.com.br/', ['User-Agent' => 'Googlebot/2.1']);
        $this->assertSame(1, PageStat::query()->where('page_variant_id', $variant->id)->sole()->visits);
    }
}
