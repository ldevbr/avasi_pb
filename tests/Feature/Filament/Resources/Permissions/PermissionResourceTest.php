<?php

namespace Tests\Feature\Filament\Resources\Permissions;

use App\Filament\Admin\Resources\Permissions\Pages\ListPermissions;
use App\Filament\Admin\Resources\Permissions\PermissionResource;
use App\Models\Permission;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PermissionResourceTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

    public function test_guests_are_redirected_to_login_when_visiting_the_permission_list(): void
    {
        $response = $this->get(PermissionResource::getUrl('index'));

        $response->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_user_without_permissions_view_permission_cannot_access_the_route_directly(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(PermissionResource::getUrl('index'));

        $response->assertForbidden();
    }

    public function test_privileged_user_can_see_permissions_in_the_list(): void
    {
        $user = User::factory()->create();
        $permission = Permission::findOrCreate('permissions.view');
        $user->givePermissionTo($permission);
        $this->actingAs($user);

        Livewire::test(ListPermissions::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$permission]);
    }

    public function test_permission_list_shows_translated_label_and_group(): void
    {
        $user = User::factory()->create();
        $permission = Permission::findOrCreate('files.view');
        $user->givePermissionTo(Permission::findOrCreate('permissions.view'));
        $this->actingAs($user);

        Livewire::test(ListPermissions::class)
            ->assertCanSeeTableRecords([$permission])
            ->assertSee(__('permissions.items')['files.view']['label'])
            ->assertSee(__('permissions.groups.files'));
    }

    public function test_permissions_cannot_be_created_from_the_panel(): void
    {
        $this->assertFalse(PermissionResource::canCreate());
    }
}
