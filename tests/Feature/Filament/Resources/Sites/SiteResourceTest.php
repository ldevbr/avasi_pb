<?php

namespace Tests\Feature\Filament\Resources\Sites;

use App\Actions\CreateAccountForUser;
use App\Enums\DomainKind;
use App\Enums\SiteStatus;
use App\Filament\Resources\Sites\Pages\CreateSite;
use App\Filament\Resources\Sites\Pages\EditSite;
use App\Filament\Resources\Sites\Pages\ListSites;
use App\Filament\Resources\Sites\Pages\ManageSiteDomains;
use App\Filament\Resources\Sites\Pages\ManageSitePages;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Account;
use App\Models\Domain;
use App\Models\Role;
use App\Models\Site;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteResourceTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * A logged-in customer: account owner with the Customer role.
     */
    private function actingAsCustomer(): User
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer);

        return $customer;
    }

    private function siteOf(User $customer, array $attributes = []): Site
    {
        return Site::factory()->for($customer->currentAccount())->create($attributes);
    }

    public function test_customer_lists_only_the_sites_of_their_account(): void
    {
        $customer = $this->actingAsCustomer();
        $own = $this->siteOf($customer);
        $foreign = Site::factory()->create();

        Livewire::test(ListSites::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$foreign]);
    }

    public function test_customer_creates_a_site_and_lands_on_its_pages(): void
    {
        $customer = $this->actingAsCustomer();

        $component = Livewire::test(CreateSite::class)
            ->fillForm(['name' => 'Loja da Ana'])
            ->call('create')
            ->assertHasNoFormErrors();

        $site = Site::query()->sole();
        $component->assertRedirect(ManageSitePages::getUrl(['record' => $site]));
        $this->assertSame('Loja da Ana', $site->name);
        $this->assertSame($customer->currentAccount()->id, $site->account_id);
        $this->assertSame(DomainKind::Temporary, $site->domains()->sole()->kind);
    }

    public function test_site_name_is_required(): void
    {
        $this->actingAsCustomer();

        Livewire::test(CreateSite::class)
            ->fillForm(['name' => ''])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required']);

        $this->assertSame(0, Site::count());
    }

    public function test_customer_renames_a_site(): void
    {
        $customer = $this->actingAsCustomer();
        $site = $this->siteOf($customer, ['name' => 'Antigo']);

        Livewire::test(EditSite::class, ['record' => $site->getRouteKey()])
            ->fillForm(['name' => 'Loja Nova'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Loja Nova', $site->refresh()->name);
    }

    public function test_customer_archives_a_site(): void
    {
        $customer = $this->actingAsCustomer();
        $site = $this->siteOf($customer);

        Livewire::test(ListSites::class)
            ->callAction(TestAction::make('archive')->table($site))
            ->assertNotified(__('sites.notifications.archived'));

        $this->assertSame(SiteStatus::Archived, $site->refresh()->status);
    }

    public function test_customer_deletes_a_site_with_its_domains(): void
    {
        $customer = $this->actingAsCustomer();
        $site = $this->siteOf($customer);
        $domain = Domain::factory()->for($site)->temporary()->create();

        Livewire::test(ListSites::class)
            ->callAction(TestAction::make('delete')->table($site));

        $this->assertModelMissing($site);
        $this->assertModelMissing($domain);
    }

    public function test_customer_cannot_open_a_site_of_another_account_by_id(): void
    {
        $this->actingAsCustomer();
        $foreign = Site::factory()->create();

        $this->get(SiteResource::getUrl('edit', ['record' => $foreign]))->assertNotFound();
        $this->get(ManageSiteDomains::getUrl(['record' => $foreign]))->assertNotFound();
    }

    public function test_account_member_without_sites_permission_is_forbidden(): void
    {
        $member = User::factory()->create();
        Account::factory()->ownedBy($member)->create();

        $this->actingAs($member)->get(SiteResource::getUrl('index'))->assertForbidden();
    }

    public function test_administrator_without_an_account_does_not_reach_customer_sites(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));

        $this->actingAs($admin)->get(SiteResource::getUrl('index'))->assertForbidden();
        $this->actingAs($admin)->get(SiteResource::getUrl('create'))->assertForbidden();
    }
}
