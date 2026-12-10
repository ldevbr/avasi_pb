<?php

namespace Tests\Feature\Http\Controllers;

use App\Actions\ResolveSiteDomain;
use App\Models\Domain;
use App\Models\Site;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class ServeSiteControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_temporary_domain_serves_the_site_home_marked_noindex(): void
    {
        $site = Site::factory()->create(['name' => 'Loja da Ana']);
        Domain::factory()->for($site)->temporary()->create(['hostname' => 'temp-k7f3x9q2.avasi.test']);

        $response = $this->get('http://temp-k7f3x9q2.avasi.test/');

        $response->assertOk();
        $response->assertSee('Loja da Ana');
        $response->assertSee(__('delivery.under_construction'));
        $response->assertHeader('X-Robots-Tag', 'noindex');
        $response->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_active_custom_domain_serves_the_site_without_noindex(): void
    {
        $site = Site::factory()->create(['name' => 'Loja da Ana']);
        Domain::factory()->for($site)->active()->create(['hostname' => 'loja-ana.com.br']);

        $response = $this->get('http://LOJA-ANA.com.br/');

        $response->assertOk();
        $response->assertSee('Loja da Ana');
        $response->assertHeaderMissing('X-Robots-Tag');
        $response->assertDontSee('noindex', false);
    }

    public function test_site_name_is_escaped(): void
    {
        $site = Site::factory()->create(['name' => '<script>alert(1)</script> Loja']);
        Domain::factory()->for($site)->active()->create(['hostname' => 'loja-ana.com.br']);

        $response = $this->get('http://loja-ana.com.br/');

        $response->assertOk();
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt; Loja', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_unknown_host_gets_the_generic_404_page(): void
    {
        $response = $this->get('http://desconhecido.com.br/');

        $response->assertNotFound();
        $response->assertSee(__('delivery.errors.not_found.title'));
        $response->assertDontSee('NotFoundHttpException');
    }

    public function test_pending_custom_domain_is_not_served(): void
    {
        Domain::factory()->create(['hostname' => 'loja-ana.com.br']);

        $this->get('http://loja-ana.com.br/')->assertNotFound();
    }

    public function test_archived_site_is_not_served(): void
    {
        $site = Site::factory()->archived()->create();
        Domain::factory()->for($site)->temporary()->create(['hostname' => 'temp-k7f3x9q2.avasi.test']);

        $this->get('http://temp-k7f3x9q2.avasi.test/')->assertNotFound();
    }

    public function test_redirect_domain_answers_301_to_the_primary_keeping_path_and_query(): void
    {
        $site = Site::factory()->create();
        Domain::factory()->for($site)->active()->primary()->create(['hostname' => 'www.loja-ana.com.br']);
        Domain::factory()->for($site)->temporary()->create(['role' => 'alias']);
        Domain::factory()->for($site)->active()->redirect()->create(['hostname' => 'loja-ana.com.br']);

        $response = $this->get('http://loja-ana.com.br/oferta?utm_source=ig');

        $response->assertMovedPermanently();
        $response->assertRedirect('http://www.loja-ana.com.br/oferta?utm_source=ig');
    }

    public function test_paths_other_than_the_home_return_404_until_pages_exist(): void
    {
        $site = Site::factory()->create();
        Domain::factory()->for($site)->temporary()->create(['hostname' => 'temp-k7f3x9q2.avasi.test']);

        $this->get('http://temp-k7f3x9q2.avasi.test/oferta')->assertNotFound();
    }

    public function test_panel_host_is_never_served_as_a_site(): void
    {
        $site = Site::factory()->create(['name' => 'Loja da Ana']);
        Domain::factory()->for($site)->active()->create(['hostname' => 'app.avasi.test']);

        $this->get('http://app.avasi.test/')->assertRedirect('http://app.avasi.test/painel');
        $this->get('http://app.avasi.test/painel/login')->assertOk()->assertDontSee('Loja da Ana');
    }

    public function test_panel_is_not_reachable_on_site_hosts(): void
    {
        $site = Site::factory()->create();
        Domain::factory()->for($site)->active()->create(['hostname' => 'loja-ana.com.br']);

        $this->get('http://loja-ana.com.br/painel/login')->assertNotFound();
    }

    public function test_admin_host_is_reserved(): void
    {
        $this->get('http://admin.avasi.test/')->assertNotFound();
    }

    public function test_base_domain_redirects_to_the_panel(): void
    {
        $this->get('http://avasi.test/')->assertRedirect('http://app.avasi.test/painel');
    }

    public function test_site_responses_do_not_start_a_session(): void
    {
        $site = Site::factory()->create();
        Domain::factory()->for($site)->temporary()->create(['hostname' => 'temp-k7f3x9q2.avasi.test']);

        $response = $this->get('http://temp-k7f3x9q2.avasi.test/');

        $response->assertOk();
        $this->assertSame([], $response->headers->getCookies());
    }

    public function test_server_errors_on_site_hosts_render_the_generic_page_without_details(): void
    {
        config(['app.debug' => false]);
        $this->mock(ResolveSiteDomain::class, fn (MockInterface $mock) => $mock->shouldReceive('handle')->andThrow(new RuntimeException('segredo interno')));

        $response = $this->get('http://loja-ana.com.br/');

        $response->assertInternalServerError();
        $response->assertSee(__('delivery.errors.server_error.title'));
        $response->assertDontSee('segredo interno');
    }

    public function test_panel_host_keeps_the_default_error_pages(): void
    {
        $response = $this->get('http://app.avasi.test/painel/inexistente');

        $response->assertNotFound();
        $response->assertDontSee(__('delivery.errors.not_found.message'));
    }
}
