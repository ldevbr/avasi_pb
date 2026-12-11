<?php

namespace Tests\Feature\Http\Controllers;

use App\Actions\PromoteVariant;
use App\Enums\PageDeliveryMode;
use App\Models\DeliveryProfile;
use App\Models\Domain;
use App\Models\Page;
use App\Models\PageStat;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\Site;
use App\Models\SiteTheme;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Process;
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

    public function test_filtered_request_serves_the_fallback_at_the_original_url(): void
    {
        $this->withoutDefer();
        $site = $this->siteOn('loja-ana.com.br');
        $fallback = $this->pageWith(
            draft: null,
            published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Conteúdo alternativo']])],
            site: $site,
            attributes: ['path' => '/alternativa', 'delivery_mode' => PageDeliveryMode::Ab],
        );
        $profile = DeliveryProfile::create(['name' => 'Campanha', 'required_query_params' => ['campaign']]);
        $page = $this->pageWith(
            draft: null,
            published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Oferta exclusiva']])],
            site: $site,
            attributes: ['path' => '/oferta', 'delivery_profile_id' => $profile->id, 'fallback_page_id' => $fallback->id],
        );

        $this->get('http://loja-ana.com.br/oferta?utm_source=email', ['User-Agent' => 'Mozilla/5.0'])
            ->assertOk()
            ->assertHeaderMissing('Location')
            ->assertSee('Conteúdo alternativo')
            ->assertDontSee('Oferta exclusiva')
            ->assertCookie('pb_v_'.$fallback->id);
        $this->assertSame(1, PageStat::query()->where('page_variant_id', $this->variantOf($fallback)->id)->sole()->visits);
        $this->assertFalse(PageStat::query()->where('page_variant_id', $this->variantOf($page)->id)->exists());

        $this->get('http://loja-ana.com.br/oferta?campaign=summer')->assertOk()->assertSee('Oferta exclusiva');
    }

    public function test_profile_switches_between_published_variants_at_the_same_address(): void
    {
        [$page, $a, $b] = $this->homeWithProfileVariants();

        $this->withCookie('pb_v_'.$page->id, (string) $a->id)
            ->get('http://loja-ana.com.br/?campaign=summer')
            ->assertOk()->assertHeaderMissing('Location')->assertSee('Variante campanha')->assertDontSee('Variante padrão');

        $this->withCookie('pb_v_'.$page->id, (string) $b->id)
            ->get('http://loja-ana.com.br/')
            ->assertOk()->assertHeaderMissing('Location')->assertSee('Variante padrão')->assertDontSee('Variante campanha');
    }

    public function test_qualified_visitors_get_the_normal_selection_when_the_matched_variant_is_paused(): void
    {
        [, $a] = $this->homeWithProfileVariants();
        app(PromoteVariant::class)->handle($a);

        $this->get('http://loja-ana.com.br/?campaign=summer')
            ->assertOk()->assertSee('Variante padrão')->assertDontSee('Variante campanha');
    }

    public function test_unqualified_visitors_get_404_when_the_fallback_variant_is_paused(): void
    {
        [, , $b] = $this->homeWithProfileVariants();
        app(PromoteVariant::class)->handle($b);

        $this->get('http://loja-ana.com.br/')->assertNotFound();
        $this->get('http://loja-ana.com.br/?campaign=summer')->assertOk()->assertSee('Variante campanha');
    }

    public function test_country_delivery_uses_the_real_ip_from_the_trusted_proxy_chain(): void
    {
        $site = $this->siteOn('loja-ana.com.br');
        $page = $this->pageWith(
            draft: null,
            published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Conteúdo Brasil']])],
            site: $site,
            attributes: ['is_home' => true],
        );
        $fallback = $this->pageWith(
            draft: null,
            published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Conteúdo internacional']])],
            site: $site,
        );
        $profile = DeliveryProfile::create(['name' => 'Brasil', 'allowed_countries' => ['BR']]);
        $page->forceFill(['delivery_profile_id' => $profile->id, 'fallback_page_id' => $fallback->id])->save();
        config([
            'trustedproxy.proxies' => ['172.30.249.10'],
            'trustedproxy.cloudflare' => ['173.245.48.0/20'],
        ]);
        Process::fake([
            '*GeoLite2-Country.mmdb*45.231.0.8*' => Process::result('"BR" <utf8_string>'),
            '*GeoLite2-Country.mmdb*8.8.8.8*' => Process::result('"US" <utf8_string>'),
        ])->preventStrayProcesses();

        $url = 'http://loja-ana.com.br/';
        $this->withServerVariables(['REMOTE_ADDR' => '173.245.48.10'])
            ->get($url, ['CF-Connecting-IP' => '45.231.0.8', 'X-Forwarded-For' => '8.8.8.8', 'X-Forwarded-Host' => 'another.example'])
            ->assertOk()->assertSee('Conteúdo Brasil');
        $this->withServerVariables(['REMOTE_ADDR' => '173.245.48.10'])
            ->get($url, ['CF-Connecting-IP' => '8.8.8.8'])
            ->assertOk()->assertSee('Conteúdo internacional');
        $this->withServerVariables(['REMOTE_ADDR' => '172.30.249.10'])
            ->get($url, ['X-Forwarded-For' => '45.231.0.8, 173.245.48.10', 'CF-Connecting-IP' => '8.8.8.8'])
            ->assertOk()->assertSee('Conteúdo Brasil');
        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->get($url, ['CF-Connecting-IP' => '45.231.0.8', 'X-Forwarded-For' => '45.231.0.8'])
            ->assertOk()->assertSee('Conteúdo internacional');
        $this->withServerVariables(['REMOTE_ADDR' => '172.30.249.11'])
            ->get($url, ['CF-Connecting-IP' => '45.231.0.8', 'X-Forwarded-For' => '45.231.0.8'])
            ->assertOk()->assertSee('Conteúdo internacional');

        Process::assertRanTimes(fn ($process) => in_array('45.231.0.8', $process->command, true), 1);
        Process::assertRanTimes(fn ($process) => in_array('8.8.8.8', $process->command, true), 1);
    }

    public function test_filtered_home_page_without_a_fallback_returns_404(): void
    {
        $site = $this->siteOn('loja-ana.com.br');
        $this->pageWith(draft: null, published: [], site: $site, attributes: ['is_home' => true]);
        $profile = DeliveryProfile::create(['name' => 'Campanha', 'block_empty_referer' => true]);
        $site->domains()->firstOrFail()->forceFill(['delivery_profile_id' => $profile->id])->save();

        $this->get('http://loja-ana.com.br/')->assertNotFound();
        $this->get('http://loja-ana.com.br/', ['Referer' => 'https://example.com/'])->assertOk();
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

    /**
     * Home page with variant A ("Variante padrão") as the fallback and B
     * ("Variante campanha") for visitors with `?campaign`.
     *
     * @return array{Page, PageVariant, PageVariant}
     */
    private function homeWithProfileVariants(): array
    {
        $site = $this->siteOn('loja-ana.com.br');
        $page = $this->pageWith(
            draft: null,
            published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Variante padrão']])],
            site: $site,
            attributes: ['is_home' => true],
        );
        $a = $this->variantOf($page);
        $b = PageVariant::factory()->for($page)->create(['key' => 'B']);
        PageVersion::factory()->for($b, 'variant')->published()->withBlocks([
            $this->makeBlock('hero.centered', ['data' => ['title' => 'Variante campanha']]),
        ])->create();
        $profile = DeliveryProfile::create(['name' => 'Campanha', 'required_query_params' => ['campaign']]);
        $page->forceFill(['delivery_profile_id' => $profile->id, 'matched_variant_id' => $b->id, 'fallback_variant_id' => $a->id])->save();

        return [$page, $a, $b];
    }
}
