<?php

namespace Tests\Feature\Filament\Resources\Roles;

use App\Filament\Admin\Resources\Roles\Pages\CreateRole;
use App\Filament\Admin\Resources\Roles\Pages\EditRole;
use App\Filament\Admin\Resources\Roles\Pages\ListRoles;
use App\Filament\Admin\Resources\Roles\RoleResource;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RoleResourceTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

    private function privilegedUser(array $permissions): User
    {
        $user = User::factory()->create();

        $user->givePermissionTo(array_map(
            fn (string $permission) => Permission::findOrCreate($permission),
            $permissions,
        ));

        return $user;
    }

    public function test_guests_are_redirected_to_login_when_visiting_the_role_list(): void
    {
        $response = $this->get(RoleResource::getUrl('index'));

        $response->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_user_without_roles_view_permission_cannot_access_the_route_directly(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(RoleResource::getUrl('index'));

        $response->assertForbidden();
    }

    public function test_privileged_user_can_see_roles_in_the_list(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view']));
        $role = Role::findOrCreate('Editor');

        Livewire::test(ListRoles::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$role]);
    }

    public function test_privileged_user_can_create_a_role(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.create']));

        Livewire::test(CreateRole::class)
            ->fillForm(['name' => 'CustomRole'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('roles', ['name' => 'CustomRole']);
    }

    public function test_privileged_user_can_manage_permissions_of_a_role(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update', 'roles.manage-permissions']));
        $role = Role::findOrCreate('Editor');
        $permission = Permission::findOrCreate('files.view');

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->fillForm(['permission_groups' => ['files' => [$permission->name]]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($role->fresh()->hasPermissionTo('files.view'));
    }

    /**
     * Regression test: permissions are grouped into one CheckboxList per
     * module (PermissionCatalog), each saved via a shared
     * mutateFormDataBeforeSave()/afterSave() hook that flattens every group
     * back into a single syncPermissions() call. Editing only one group must
     * not silently wipe permissions belonging to a different, untouched
     * group — every group's hydrated state travels with the form submission.
     */
    public function test_editing_one_permission_group_does_not_clear_permissions_in_another_group(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update', 'roles.manage-permissions']));
        $role = Role::findOrCreate('Editor');
        $role->syncPermissions([
            Permission::findOrCreate('announcements.view'),
            Permission::findOrCreate('users.create'),
            Permission::findOrCreate('audit.view'),
        ]);
        $filesPermission = Permission::findOrCreate('files.view');

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->fillForm(['permission_groups' => ['files' => [$filesPermission->name]]])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $role->fresh();
        $this->assertTrue($fresh->hasPermissionTo('files.view'), 'The newly added permission must be saved.');
        $this->assertTrue($fresh->hasPermissionTo('announcements.view'), 'An untouched group must survive the save.');
        $this->assertTrue($fresh->hasPermissionTo('users.create'), 'An untouched group must survive the save.');
        $this->assertTrue($fresh->hasPermissionTo('audit.view'), 'An untouched group must survive the save.');
    }

    public function test_user_without_manage_permissions_permission_cannot_change_role_permissions(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update']));
        $role = Role::findOrCreate('Editor');

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->assertFormFieldIsHidden('permission_groups.files');
    }

    public function test_user_without_roles_delete_permission_does_not_see_the_delete_action(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update']));
        $role = Role::findOrCreate('CustomRole');

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->assertActionHidden(DeleteAction::class);
    }

    public function test_privileged_user_can_delete_a_custom_unused_role(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update', 'roles.delete']));
        $role = Role::findOrCreate('CustomRole');

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_structural_role_cannot_be_deleted(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update', 'roles.delete']));

        foreach (Role::STRUCTURAL_NAMES as $name) {
            $role = Role::findOrCreate($name);

            Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
                ->callAction(DeleteAction::class)
                ->assertNotified();

            Livewire::test(ListRoles::class)
                ->callAction(TestAction::make('delete')->table($role))
                ->assertNotified();

            $this->assertDatabaseHas('roles', ['id' => $role->id]);
        }
    }

    public function test_role_model_structural_and_usage_helpers(): void
    {
        $custom = Role::findOrCreate('CustomRole');

        $this->assertTrue(Role::findOrCreate('Administrator')->isStructural());
        $this->assertTrue(Role::findOrCreate('User')->isStructural());
        $this->assertFalse($custom->isStructural());
        $this->assertFalse($custom->isInUseByAnyUser());

        User::factory()->create()->assignRole($custom);

        $this->assertTrue($custom->isInUseByAnyUser());
    }

    public function test_role_label_is_translated_for_structural_names_and_falls_back_to_the_name(): void
    {
        $this->assertSame(__('roles.names.Administrator'), Role::label('Administrator'));
        $this->assertSame('CustomRole', Role::label('CustomRole'));
    }

    public function test_deleting_a_role_assigned_to_a_user_is_blocked_with_a_friendly_notification(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update', 'roles.delete']));
        $role = Role::findOrCreate('CustomRole');
        User::factory()->create()->assignRole($role);

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->callAction(DeleteAction::class)
            ->assertNotified();

        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }

    public function test_privileged_user_can_delete_a_role_directly_from_the_list(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.delete']));
        $role = Role::findOrCreate('CustomRole');

        Livewire::test(ListRoles::class)
            ->callAction(TestAction::make('delete')->table($role));

        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_user_without_roles_delete_permission_does_not_see_the_delete_action_in_the_list(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view']));
        $role = Role::findOrCreate('CustomRole');

        Livewire::test(ListRoles::class)
            ->assertActionHidden(TestAction::make('delete')->table($role));
    }

    public function test_saving_a_role_without_manage_permissions_preserves_its_permissions(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update']));
        $role = Role::findOrCreate('Editor');
        $role->syncPermissions([Permission::findOrCreate('files.view'), Permission::findOrCreate('audit.view')]);

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->fillForm(['name' => 'Editor Renamed'])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $role->fresh();
        $this->assertSame('Editor Renamed', $fresh->name);
        $this->assertTrue($fresh->hasPermissionTo('files.view'));
        $this->assertTrue($fresh->hasPermissionTo('audit.view'));
    }

    public function test_creating_a_role_without_manage_permissions_creates_it_without_permissions(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.create']));

        Livewire::test(CreateRole::class)
            ->fillForm(['name' => 'Bare'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertCount(0, Role::findByName('Bare')->permissions);
    }

    public function test_structural_role_name_is_disabled_and_cannot_be_changed_even_when_tampered(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update']));

        foreach (Role::STRUCTURAL_NAMES as $name) {
            $role = Role::findOrCreate($name);

            Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
                ->assertFormFieldIsDisabled('name')
                ->set('data.name', 'Hacked')
                ->call('save');

            $this->assertSame($name, $role->fresh()->name);
        }
    }

    public function test_custom_role_name_is_editable(): void
    {
        $this->actingAs($this->privilegedUser(['roles.view', 'roles.update']));
        $role = Role::findOrCreate('CustomRole');

        Livewire::test(EditRole::class, ['record' => $role->getRouteKey()])
            ->assertFormFieldIsEnabled('name');
    }
}
