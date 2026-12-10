<?php

namespace Tests\Feature\Services;

use App\Actions\CheckDomainCertificate;
use App\Actions\RemoveDomain;
use App\Actions\VerifyDomain;
use App\Contracts\DnsResolver;
use App\Contracts\DomainProvisioner;
use App\Enums\DomainStatus;
use App\Jobs\CheckProvisioningDomains;
use App\Jobs\DeprovisionPloiTenant;
use App\Jobs\ProvisionPloiTenant;
use App\Models\Account;
use App\Models\Domain;
use App\Models\Site;
use App\Models\User;
use App\Notifications\DomainProvisioningFailed;
use App\Services\PloiClient;
use App\Services\PloiDomainProvisioner;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Sleep;
use Tests\Fixtures\FakeDnsResolver;
use Tests\TestCase;

class PloiDomainProvisionerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const string TENANTS = 'https://ploi.test/api/servers/11/sites/22/tenants';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'platform.domain_provisioner' => 'ploi',
            'services.ploi' => ['token' => 'ploi-test-token', 'server_id' => 11, 'site_id' => 22, 'base_url' => 'https://ploi.test/api'],
        ]);
        Sleep::fake();
        Http::preventStrayRequests();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function customDomain(DomainStatus $status = DomainStatus::Verified, ?User $owner = null): Domain
    {
        $account = Account::factory()->ownedBy($owner ?? User::factory()->create())->create();
        $site = Site::factory()->for($account)->create(['name' => 'Loja da Ana']);
        app(CurrentAccount::class)->set($account);

        return Domain::factory()->for($site)->create([
            'hostname' => 'loja-ana.com.br',
            'status' => $status,
            'verified_at' => now(),
            'last_checked_at' => now(),
        ]);
    }

    private function provision(Domain $domain): void
    {
        app(CurrentAccount::class)->clear();
        (new ProvisionPloiTenant($domain->id, $domain->account_id))->handle(app(CurrentAccount::class), app(PloiClient::class));
    }

    public function test_ploi_driver_is_bound_and_verification_queues_the_provisioning(): void
    {
        Queue::fake();
        Notification::fake();
        $domain = $this->customDomain(DomainStatus::Pending);
        $this->app->instance(DnsResolver::class, new FakeDnsResolver(cnames: ['loja-ana.com.br' => ['sites.avasi.test']]));

        $this->assertInstanceOf(PloiDomainProvisioner::class, app(DomainProvisioner::class));

        app(VerifyDomain::class)->handle($domain);

        $this->assertSame(DomainStatus::Verified, $domain->refresh()->status);
        Queue::assertPushedOn('domains', ProvisionPloiTenant::class, fn (ProvisionPloiTenant $job): bool => $job->domainId === $domain->id);
    }

    public function test_creates_the_tenant_and_requests_the_certificate_with_a_signed_webhook(): void
    {
        $domain = $this->customDomain();
        Http::fake([
            self::TENANTS => Http::sequence()
                ->push(['data' => ['main' => 'avasi.com.br', 'tenants' => ['outra-loja.com.br']]])
                ->push(['message' => 'ok']),
            self::TENANTS.'/loja-ana.com.br/request-certificate' => Http::response(['message' => 'ok']),
        ]);

        $this->provision($domain);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'POST' && $request->url() === self::TENANTS
            && $request['tenants'] === ['loja-ana.com.br'] && $request->hasHeader('Authorization', 'Bearer ploi-test-token'));

        Http::assertSent(function (Request $request) use ($domain): bool {
            if (! str_ends_with($request->url(), '/request-certificate')) {
                return false;
            }

            $webhook = HttpRequest::create($request['webhook']);

            return $request['domains'] === 'loja-ana.com.br'
                && str_contains($request['webhook'], '/_ploi/certificado/'.$domain->id)
                && app('url')->hasValidSignature($webhook);
        });

        $domain->refresh();
        $this->assertSame(DomainStatus::Verified, $domain->status);
        $this->assertNull($domain->last_error);
    }

    public function test_existing_tenant_is_not_created_again(): void
    {
        $domain = $this->customDomain();
        Http::fake([
            self::TENANTS => Http::response(['data' => ['tenants' => ['loja-ana.com.br']]]),
            self::TENANTS.'/loja-ana.com.br/request-certificate' => Http::response(['message' => 'ok']),
        ]);

        $this->provision($domain);

        Http::assertSentCount(2);
        Http::assertNotSent(fn (Request $request): bool => $request->method() === 'POST' && $request->url() === self::TENANTS);
    }

    public function test_api_failure_is_recorded_and_retried_by_the_queue(): void
    {
        $domain = $this->customDomain();
        Http::fake([
            self::TENANTS => Http::sequence()
                ->push(['data' => ['tenants' => []]])
                ->push(['message' => 'Server error'], 500)
                ->push(['message' => 'Server error'], 500)
                ->push(['message' => 'Server error'], 500),
        ]);

        try {
            $this->provision($domain);
            $this->fail('A failed API call must throw so the queue retries.');
        } catch (RequestException) {
            $this->assertSame(ProvisionPloiTenant::ERROR_TENANT, $domain->refresh()->last_error);
        }

        Http::assertSentCount(4);
    }

    public function test_webhook_activates_the_domain_and_refuses_an_invalid_signature(): void
    {
        $domain = $this->customDomain();
        $url = ProvisionPloiTenant::webhookUrl($domain);
        app(CurrentAccount::class)->clear();

        $this->post($url.'x')->assertForbidden();
        $this->assertSame(DomainStatus::Verified, $domain->refresh()->status);

        $this->post($url)->assertNoContent();
        $this->post($url)->assertNoContent();

        $domain->refresh();
        $this->assertSame(DomainStatus::Active, $domain->status);
        $this->assertNotNull($domain->provisioned_at);
    }

    public function test_https_check_activates_a_domain_already_serving_its_certificate(): void
    {
        $domain = $this->customDomain();
        $domain->update(['last_checked_at' => now()->subMinutes(20)]);
        Http::fake(['https://loja-ana.com.br/' => Http::response('', 200)]);

        (new CheckProvisioningDomains)->handle(app(CurrentAccount::class), app(CheckDomainCertificate::class));

        $this->assertSame(DomainStatus::Active, $domain->refresh()->status);
    }

    public function test_certificate_timeout_is_recorded_and_owners_are_notified_once(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $domain = $this->customDomain(owner: $owner);
        $domain->update(['last_checked_at' => now()->subHours(3)]);
        $recent = Domain::factory()->for($domain->site)->create(['hostname' => 'nova.com.br', 'status' => DomainStatus::Verified, 'last_checked_at' => now()->subMinutes(5)]);
        Http::fake(['https://loja-ana.com.br/' => Http::failedConnection()]);

        $job = new CheckProvisioningDomains;
        $job->handle(app(CurrentAccount::class), app(CheckDomainCertificate::class));
        $job->handle(app(CurrentAccount::class), app(CheckDomainCertificate::class));

        $this->assertSame(CheckDomainCertificate::ERROR_TIMEOUT, $domain->refresh()->last_error);
        $this->assertSame(DomainStatus::Verified, $domain->status);
        $this->assertNull($recent->refresh()->last_error);
        Notification::assertSentToTimes($owner, DomainProvisioningFailed::class, 1);
    }

    public function test_removing_a_domain_deletes_the_tenant_and_accepts_a_missing_one(): void
    {
        $domain = $this->customDomain(DomainStatus::Active);
        Http::fake([self::TENANTS.'/loja-ana.com.br' => Http::response(['message' => 'Not found'], 404)]);

        app(RemoveDomain::class)->handle($domain);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'DELETE' && $request->url() === self::TENANTS.'/loja-ana.com.br');
        $this->assertModelMissing($domain);
    }

    public function test_tenant_of_a_hostname_added_again_is_kept(): void
    {
        $this->customDomain(DomainStatus::Active);
        Http::fake();

        (new DeprovisionPloiTenant('loja-ana.com.br'))->handle(app(PloiClient::class));

        Http::assertNothingSent();
    }
}
