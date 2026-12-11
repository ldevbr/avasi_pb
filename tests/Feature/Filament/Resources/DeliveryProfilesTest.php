<?php

namespace Tests\Feature\Filament\Resources;

use App\Actions\CreateAccountForUser;
use App\Actions\SaveDeliveryAssignment;
use App\Filament\Pages\PageEditor;
use App\Filament\Resources\DeliveryProfiles\Pages\ListDeliveryProfiles;
use App\Filament\Resources\DeliveryProfiles\Schemas\DeliveryProfileForm;
use App\Filament\Resources\Sites\Pages\ManageSiteDomains;
use App\Models\Account;
use App\Models\DeliveryProfile;
use App\Models\Domain;
use App\Models\Page;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\Site;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class DeliveryProfilesTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        app(CreateAccountForUser::class)->handle($customer, 'Conta de teste');
        $this->actingAs($customer);
    }

    public function test_customer_creates_and_edits_a_profile_from_the_library(): void
    {
        Livewire::test(ListDeliveryProfiles::class)
            ->callAction(TestAction::make('createDeliveryProfile')->table(), data: [
                'name' => 'Brasil Mobile',
                'allowed_countries' => ['BR'],
                'allowed_devices' => ['mobile'],
                'blocked_asns' => ['AS16509'],
                'block_datacenter_ips' => true,
                'required_query_params' => ['utm_source'],
                'block_empty_referer' => true,
            ])
            ->assertHasNoFormErrors()
            ->assertNotified(__('delivery_profiles.saved'));

        $profile = DeliveryProfile::query()->sole();
        $this->assertSame([16509], $profile->blocked_asns);
        $this->assertSame(['BR'], $profile->allowed_countries);
        $this->assertSame(['mobile'], $profile->allowed_devices);
        $this->assertSame(['utm_source'], $profile->required_query_params);
        $this->assertTrue($profile->block_datacenter_ips);
        $this->assertTrue($profile->block_empty_referer);

        Livewire::test(ListDeliveryProfiles::class)
            ->callAction(TestAction::make('editDeliveryProfile')->table($profile), data: ['is_active' => false])
            ->assertHasNoFormErrors()
            ->assertNotified(__('delivery_profiles.saved'));

        $this->assertFalse($profile->refresh()->is_active);
        $this->assertSame([16509], $profile->blocked_asns);
    }

    public function test_country_options_list_only_real_countries(): void
    {
        $countries = DeliveryProfileForm::countries();

        $this->assertArrayHasKey('BR', $countries);
        $this->assertArrayHasKey('XK', $countries);
        $this->assertArrayNotHasKey('EU', $countries);
        $this->assertArrayNotHasKey('UN', $countries);
        $this->assertArrayNotHasKey('ZZ', $countries);
    }

    public function test_library_hides_profiles_from_other_accounts(): void
    {
        $own = DeliveryProfile::create(['name' => 'Meu perfil']);
        $foreign = $this->foreignProfile();

        Livewire::test(ListDeliveryProfiles::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$foreign]);
    }

    public function test_customer_can_set_and_clear_the_domain_default(): void
    {
        $site = Site::factory()->for(auth()->user()->currentAccount())->create();
        $domain = Domain::factory()->for($site)->active()->create();
        $profile = DeliveryProfile::create(['name' => 'Padrão']);

        $component = Livewire::test(ManageSiteDomains::class, ['record' => $site->getRouteKey()]);
        $component->callAction(TestAction::make('editDelivery')->table($domain), data: ['delivery_profile_id' => $profile->id])
            ->assertHasNoFormErrors()
            ->assertNotified(__('delivery_profiles.assignment_saved'));
        $this->assertSame($profile->id, $domain->refresh()->delivery_profile_id);

        $component->callAction(TestAction::make('editDelivery')->table($domain), data: ['delivery_profile_id' => null])
            ->assertHasNoFormErrors();
        $this->assertNull($domain->refresh()->delivery_profile_id);
    }

    public function test_editor_saves_a_page_override_and_fallback(): void
    {
        $site = Site::factory()->for(auth()->user()->currentAccount())->create();
        $page = $this->pageWith(site: $site);
        $fallback = $this->pageWith(published: [], site: $site);
        $profile = DeliveryProfile::create(['name' => 'Campanha']);

        Livewire::test(PageEditor::class, ['record' => $page->getRouteKey()])
            ->callAction('delivery', data: ['delivery_profile_id' => $profile->id, 'fallback_page_id' => $fallback->id])
            ->assertHasNoFormErrors()
            ->assertNotified(__('delivery_profiles.assignment_saved'));

        $this->assertSame($profile->id, $page->refresh()->delivery_profile_id);
        $this->assertSame($fallback->id, $page->fallback_page_id);
    }

    public function test_editor_can_assign_two_variants_and_rejects_variants_from_another_page(): void
    {
        $site = Site::factory()->for(auth()->user()->currentAccount())->create();
        $page = $this->pageWith(published: [], site: $site);
        $a = $this->variantOf($page);
        $b = PageVariant::factory()->for($page)->create(['key' => 'B']);
        PageVersion::factory()->for($b, 'variant')->published()->create();
        $profile = DeliveryProfile::create(['name' => 'Campanha']);

        Livewire::test(PageEditor::class, ['record' => $page->getRouteKey()])
            ->callAction('delivery', data: ['delivery_profile_id' => $profile->id, 'matched_variant_id' => $b->id, 'fallback_variant_id' => $a->id])
            ->assertHasNoFormErrors()
            ->assertNotified(__('delivery_profiles.assignment_saved'));

        $this->assertSame($b->id, $page->refresh()->matched_variant_id);
        $this->assertSame($a->id, $page->fallback_variant_id);

        $otherPage = $this->pageWith(published: [], site: $site);
        $this->expectException(ValidationException::class);
        app(SaveDeliveryAssignment::class)->handle($page, $profile->id, matchedVariantId: $this->variantOf($otherPage)->id);
    }

    public function test_assignment_rejects_profiles_from_other_accounts_and_invalid_fallbacks(): void
    {
        $account = auth()->user()->currentAccount();
        $site = Site::factory()->for($account)->create();
        $otherSite = Site::factory()->for($account)->create();
        $page = $this->pageWith(site: $site);
        $draft = $this->pageWith(site: $site);
        $otherSitePage = $this->pageWith(published: [], site: $otherSite);
        $foreign = $this->foreignProfile();
        $domain = Domain::factory()->for($site)->active()->create();

        $this->assertAssignmentRejected($domain, $foreign->id, null, 'delivery_profile_id');
        $this->assertAssignmentRejected($page, $foreign->id, null, 'delivery_profile_id');
        $this->assertAssignmentRejected($page, null, $page->id, 'fallback_page_id');
        $this->assertAssignmentRejected($page, null, $draft->id, 'fallback_page_id');
        $this->assertAssignmentRejected($page, null, $otherSitePage->id, 'fallback_page_id');
        $this->assertNull($domain->refresh()->delivery_profile_id);
        $this->assertNull($page->refresh()->fallback_page_id);
    }

    private function assertAssignmentRejected(Page|Domain $record, ?int $profile, ?int $fallback, string $field): void
    {
        try {
            app(SaveDeliveryAssignment::class)->handle($record, $profile, $fallback);
            $this->fail('The invalid delivery assignment was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
        }
    }

    private function foreignProfile(): DeliveryProfile
    {
        $profile = new DeliveryProfile(['name' => 'Perfil externo']);
        $profile->tenant_id = Account::factory()->create()->id;
        $profile->save();

        return $profile;
    }
}
