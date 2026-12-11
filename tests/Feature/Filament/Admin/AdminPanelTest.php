<?php

namespace Tests\Feature\Filament\Admin;

use App\Actions\CreateAccountForUser;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_administrator_finds_the_platform_tools_in_the_admin_panel(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::ADMINISTRATOR);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee(__('navigation.groups.access'))
            ->assertSee(__('components.reviews.navigation'));
    }

    public function test_customer_panel_no_longer_lists_the_platform_tools(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::ADMINISTRATOR);

        $this->actingAs($admin)->get('/painel')
            ->assertOk()
            ->assertDontSee(__('navigation.groups.access'))
            ->assertDontSee(__('navigation.items.horizon'));
    }

    public function test_customer_cannot_enter_the_admin_panel(): void
    {
        $customer = User::factory()->create();
        app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_staff_with_one_platform_permission_can_enter(): void
    {
        $staff = User::factory()->create();
        $staff->givePermissionTo(Permission::findByName('files.view'));

        $this->actingAs($staff)->get('/admin')->assertOk();
    }
}
