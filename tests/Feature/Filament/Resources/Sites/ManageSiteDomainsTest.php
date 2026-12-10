<?php

namespace Tests\Feature\Filament\Resources\Sites;

use App\Actions\CreateAccountForUser;
use App\Contracts\DnsResolver;
use App\Enums\DomainRole;
use App\Enums\DomainStatus;
use App\Filament\Resources\Sites\Pages\ManageSiteDomains;
use App\Models\Domain;
use App\Models\Site;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\Fixtures\FakeDnsResolver;
use Tests\TestCase;

class ManageSiteDomainsTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * A site of a logged-in customer, with its temporary domain.
     */
    private function customerSite(): Site
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer);

        $site = Site::factory()->for($account)->create();
        Domain::factory()->for($site)->temporary()->create();

        return $site;
    }

    private function page(Site $site): mixed
    {
        return Livewire::test(ManageSiteDomains::class, ['record' => $site->getRouteKey()]);
    }

    public function test_lists_the_domains_of_the_site_only(): void
    {
        $site = $this->customerSite();
        $custom = Domain::factory()->for($site)->create();
        $otherSiteDomain = Domain::factory()->for(Site::factory()->for($site->account))->create();

        $this->page($site)
            ->assertOk()
            ->assertCanSeeTableRecords([$site->primaryDomain, $custom])
            ->assertCanNotSeeTableRecords([$otherSiteDomain]);
    }

    public function test_customer_adds_a_custom_domain(): void
    {
        $site = $this->customerSite();

        $this->page($site)
            ->callAction(TestAction::make('addDomain')->table(), data: ['hostname' => 'WWW.Loja-Ana.com.br', 'role' => 'redirect'])
            ->assertHasNoFormErrors()
            ->assertNotified(__('domains.notifications.added'));

        $domain = $site->domains()->where('hostname', 'www.loja-ana.com.br')->sole();
        $this->assertSame(DomainStatus::Pending, $domain->status);
        $this->assertSame(DomainRole::Redirect, $domain->role);
    }

    public function test_adding_a_platform_domain_shows_the_reason(): void
    {
        $site = $this->customerSite();

        $this->page($site)
            ->callAction(TestAction::make('addDomain')->table(), data: ['hostname' => 'loja.avasi.test', 'role' => 'alias'])
            ->assertHasFormErrors(['hostname' => [__('domains.validation.platform')]]);

        $this->assertSame(1, $site->domains()->count());
    }

    public function test_verify_now_activates_a_domain_whose_dns_points_to_the_platform(): void
    {
        $site = $this->customerSite();
        $domain = Domain::factory()->for($site)->create(['hostname' => 'loja-ana.com.br']);
        $this->app->instance(DnsResolver::class, new FakeDnsResolver(cnames: ['loja-ana.com.br' => ['sites.avasi.test']]));

        $this->page($site)
            ->callAction(TestAction::make('verify')->table($domain))
            ->assertNotified(__('domains.notifications.verified'));

        $this->assertSame(DomainStatus::Active, $domain->refresh()->status);
    }

    public function test_verify_now_reports_a_domain_still_failing(): void
    {
        $site = $this->customerSite();
        $domain = Domain::factory()->for($site)->create(['hostname' => 'loja-ana.com.br']);
        $this->app->instance(DnsResolver::class, new FakeDnsResolver);

        $this->page($site)
            ->callAction(TestAction::make('verify')->table($domain))
            ->assertNotified(__('domains.notifications.still_failing'));

        $this->assertSame(DomainStatus::Failing, $domain->refresh()->status);
    }

    public function test_customer_makes_an_active_domain_primary(): void
    {
        $site = $this->customerSite();
        $temporary = $site->primaryDomain;
        $custom = Domain::factory()->for($site)->active()->create();

        $this->page($site)
            ->callAction(TestAction::make('makePrimary')->table($custom))
            ->assertNotified(__('domains.notifications.made_primary'));

        $this->assertSame(DomainRole::Primary, $custom->refresh()->role);
        $this->assertSame(DomainRole::Alias, $temporary->refresh()->role);
    }

    public function test_pending_domain_cannot_be_made_primary(): void
    {
        $site = $this->customerSite();
        $pending = Domain::factory()->for($site)->create();

        $this->page($site)->assertActionHidden(TestAction::make('makePrimary')->table($pending));
    }

    public function test_customer_removes_a_custom_domain(): void
    {
        $site = $this->customerSite();
        $custom = Domain::factory()->for($site)->create();

        $this->page($site)
            ->callAction(TestAction::make('remove')->table($custom))
            ->assertNotified(__('domains.notifications.removed'));

        $this->assertModelMissing($custom);
    }

    public function test_temporary_domain_cannot_be_removed_or_verified(): void
    {
        $site = $this->customerSite();

        $this->page($site)
            ->assertActionHidden(TestAction::make('remove')->table($site->primaryDomain))
            ->assertActionHidden(TestAction::make('verify')->table($site->primaryDomain));
    }
}
