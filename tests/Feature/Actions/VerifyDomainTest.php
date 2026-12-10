<?php

namespace Tests\Feature\Actions;

use App\Actions\VerifyDomain;
use App\Contracts\DnsResolver;
use App\Enums\DomainStatus;
use App\Models\Account;
use App\Models\Domain;
use App\Models\Site;
use App\Models\User;
use App\Notifications\DomainFailing;
use App\Notifications\DomainVerified;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Fixtures\FakeDnsResolver;
use Tests\TestCase;

class VerifyDomainTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * A custom domain of a site whose account has `$owner` as owner.
     */
    private function customDomain(User $owner, string $state = 'pending'): Domain
    {
        $account = Account::factory()->ownedBy($owner)->create();
        $site = Site::factory()->for($account)->create(['name' => 'Loja da Ana']);
        app(CurrentAccount::class)->set($account);

        $factory = Domain::factory()->for($site);
        $factory = match ($state) {
            'failing' => $factory->failing(),
            'active' => $factory->active(),
            default => $factory,
        };

        return $factory->create(['hostname' => 'loja-ana.com.br']);
    }

    private function fakeDns(FakeDnsResolver $resolver): void
    {
        $this->app->instance(DnsResolver::class, $resolver);
    }

    public function test_domain_with_cname_to_the_target_becomes_active_and_owners_are_notified(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $domain = $this->customDomain($owner);
        $this->fakeDns(new FakeDnsResolver(cnames: ['loja-ana.com.br' => ['SITES.avasi.test.']]));

        app(VerifyDomain::class)->handle($domain);

        $domain->refresh();
        $this->assertSame(DomainStatus::Active, $domain->status);
        $this->assertNotNull($domain->verified_at);
        $this->assertNotNull($domain->last_checked_at);
        $this->assertNull($domain->last_error);
        Notification::assertSentTo($owner, DomainVerified::class, fn (DomainVerified $notification): bool => $notification->hostname === 'loja-ana.com.br'
            && $notification->siteName === 'Loja da Ana');
    }

    public function test_apex_domain_with_an_accepted_ip_becomes_active(): void
    {
        Notification::fake();
        $domain = $this->customDomain(User::factory()->create());
        $this->fakeDns(new FakeDnsResolver(ips: ['loja-ana.com.br' => ['198.51.100.7', '203.0.113.10']]));

        app(VerifyDomain::class)->handle($domain);

        $this->assertSame(DomainStatus::Active, $domain->refresh()->status);
    }

    public function test_domain_not_pointing_to_the_platform_fails_and_owners_are_notified_once(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $domain = $this->customDomain($owner);
        $this->fakeDns(new FakeDnsResolver(cnames: ['loja-ana.com.br' => ['outro-servidor.com']], ips: ['loja-ana.com.br' => ['198.51.100.7']]));

        app(VerifyDomain::class)->handle($domain);
        app(VerifyDomain::class)->handle($domain->refresh());

        $this->assertSame(DomainStatus::Failing, $domain->status);
        $this->assertSame(VerifyDomain::ERROR_DNS_NOT_POINTING, $domain->last_error);
        Notification::assertSentToTimes($owner, DomainFailing::class, 1);
        Notification::assertNotSentTo($owner, DomainVerified::class);
    }

    public function test_failing_domain_that_points_again_becomes_active(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $domain = $this->customDomain($owner, 'failing');
        $this->fakeDns(new FakeDnsResolver(cnames: ['loja-ana.com.br' => ['sites.avasi.test']]));

        app(VerifyDomain::class)->handle($domain);

        $this->assertSame(DomainStatus::Active, $domain->refresh()->status);
        Notification::assertSentTo($owner, DomainVerified::class);
    }

    public function test_active_domain_whose_dns_disappeared_starts_failing(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $domain = $this->customDomain($owner, 'active');
        $this->fakeDns(new FakeDnsResolver);

        app(VerifyDomain::class)->handle($domain);

        $this->assertSame(DomainStatus::Failing, $domain->refresh()->status);
        Notification::assertSentTo($owner, DomainFailing::class);
    }

    public function test_active_domain_still_pointing_stays_active_without_notifications(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $domain = $this->customDomain($owner, 'active');
        $this->fakeDns(new FakeDnsResolver(cnames: ['loja-ana.com.br' => ['sites.avasi.test']]));

        app(VerifyDomain::class)->handle($domain);

        $this->assertSame(DomainStatus::Active, $domain->refresh()->status);
        Notification::assertNothingSent();
    }
}
