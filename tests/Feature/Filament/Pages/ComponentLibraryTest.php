<?php

namespace Tests\Feature\Filament\Pages;

use App\Actions\CreateAccountForUser;
use App\Filament\Pages\ComponentLibrary;
use App\Models\Role;
use App\Models\SavedBlock;
use App\Models\User;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ComponentLibraryTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function actingAsCustomer(): User
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer);

        return $customer;
    }

    public function test_customer_browses_the_catalog_under_the_library_group(): void
    {
        $this->actingAsCustomer();

        $response = $this->get(ComponentLibrary::getUrl());

        $response->assertOk();
        $response->assertSee(__('components.items.hero_image_right'), false);
        $response->assertSeeInOrder([__('navigation.groups.library'), __('components.library.navigation')]);
    }

    public function test_saved_block_can_be_deleted(): void
    {
        $this->actingAsCustomer();
        $saved = SavedBlock::query()->create([
            'name' => 'Hero BF',
            'component' => 'hero.centered',
            'block' => BlockData::create(app(ComponentRegistry::class)->get('hero.centered')),
        ]);

        Livewire::test(ComponentLibrary::class)
            ->callAction(TestAction::make('deleteSaved')->arguments(['saved' => $saved->id]))
            ->assertNotified(__('components.saved.deleted'));

        $this->assertModelMissing($saved);
    }

    public function test_administrator_without_an_account_does_not_see_it(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));

        $this->actingAs($admin)->get(ComponentLibrary::getUrl())->assertForbidden();
    }
}
