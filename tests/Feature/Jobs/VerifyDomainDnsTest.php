<?php

namespace Tests\Feature\Jobs;

use App\Contracts\DnsResolver;
use App\Enums\DomainStatus;
use App\Jobs\VerifyDomainDns;
use App\Models\Domain;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Fixtures\FakeDnsResolver;
use Tests\TestCase;

class VerifyDomainDnsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_verifies_the_domain_inside_its_own_account_without_a_logged_in_user(): void
    {
        Notification::fake();
        $domain = Domain::factory()->create(['hostname' => 'loja-ana.com.br']);
        $this->app->instance(DnsResolver::class, new FakeDnsResolver(cnames: ['loja-ana.com.br' => ['sites.avasi.test']]));

        VerifyDomainDns::dispatchSync($domain->id, $domain->account_id);

        $this->assertSame(DomainStatus::Active, $domain->refresh()->status);
        $this->assertSame($domain->account_id, app(CurrentAccount::class)->id());
    }

    public function test_ignores_a_domain_that_does_not_belong_to_the_given_account(): void
    {
        $domain = Domain::factory()->create(['hostname' => 'loja-ana.com.br']);
        $otherAccountDomain = Domain::factory()->create();
        $this->app->instance(DnsResolver::class, new FakeDnsResolver(cnames: ['loja-ana.com.br' => ['sites.avasi.test']]));

        VerifyDomainDns::dispatchSync($domain->id, $otherAccountDomain->account_id);

        $this->assertSame(DomainStatus::Pending, $domain->refresh()->status);
    }
}
