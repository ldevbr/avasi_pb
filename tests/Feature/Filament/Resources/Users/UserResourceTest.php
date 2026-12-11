<?php

namespace Tests\Feature\Filament\Resources\Users;

use App\Enums\AccountRole;
use App\Filament\Admin\Resources\Users\Pages\CreateUser;
use App\Filament\Admin\Resources\Users\Pages\EditUser;
use App\Filament\Admin\Resources\Users\Pages\ListUsers;
use App\Filament\Admin\Resources\Users\UserResource;
use App\Models\Account;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class UserResourceTest extends TestCase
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

    private function fullyPrivilegedUser(): User
    {
        return $this->privilegedUser([
            'users.view',
            'users.create',
            'users.update',
            'users.activate',
            'users.deactivate',
            'users.reset-password',
            'users.manage-roles',
            'users.delete',
        ]);
    }

    public function test_guests_are_redirected_to_login_when_visiting_the_user_list(): void
    {
        $response = $this->get(UserResource::getUrl('index'));

        $response->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_user_without_users_view_permission_cannot_view_the_user_list(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ListUsers::class)
            ->assertForbidden();
    }

    public function test_user_without_users_view_permission_cannot_access_the_route_directly(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(UserResource::getUrl('index'));

        $response->assertForbidden();
    }

    public function test_privileged_user_can_see_users_in_the_list(): void
    {
        $this->actingAs($this->privilegedUser(['users.view']));
        $users = User::factory()->count(3)->create();

        Livewire::test(ListUsers::class)
            ->assertOk()
            ->assertCanSeeTableRecords($users);
    }

    public function test_privileged_user_can_create_a_user(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Maria Souza',
                'email' => 'maria@example.com',
                'password' => 'secret123',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'name' => 'Maria Souza',
            'email' => 'maria@example.com',
        ]);
    }

    public function test_privileged_user_can_update_a_user(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());
        $target = User::factory()->create(['name' => 'Nome Antigo']);

        Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
            ->fillForm([
                'name' => 'Nome Novo',
                'email' => $target->email,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => 'Nome Novo',
        ]);
    }

    public function test_privileged_user_can_assign_a_role_to_a_user(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());
        $target = User::factory()->create();
        Role::findOrCreate('Editor');

        Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
            ->fillForm([
                'name' => $target->name,
                'email' => $target->email,
                'roles' => [Role::findByName('Editor')->id],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($target->fresh()->hasRole('Editor'));
    }

    public function test_user_without_manage_roles_permission_cannot_change_roles_of_a_user(): void
    {
        $this->actingAs($this->privilegedUser(['users.view', 'users.update']));
        $target = User::factory()->create();
        $role = Role::findOrCreate('Editor');

        Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
            ->assertFormFieldIsHidden('roles')
            ->fillForm([
                'name' => $target->name,
                'email' => $target->email,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertFalse($target->fresh()->hasRole($role));
    }

    public function test_privileged_user_can_reset_another_users_password(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());
        $target = User::factory()->create(['password' => 'old-password']);

        Livewire::test(ListUsers::class)
            ->callAction(
                TestAction::make('resetPassword')->table($target),
                data: ['password' => 'brand-new-password'],
            );

        $this->assertTrue(Hash::check('brand-new-password', $target->fresh()->password));
    }

    public function test_privileged_user_can_deactivate_a_user_without_deleting_it(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());
        $target = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('deactivate')->table($target));

        $target->refresh();
        $this->assertFalse($target->is_active);
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_privileged_user_can_reactivate_a_deactivated_user(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());
        $target = User::factory()->inactive()->create();

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('activate')->table($target));

        $this->assertTrue($target->fresh()->is_active);
    }

    public function test_user_without_activation_permissions_does_not_see_activation_actions(): void
    {
        $this->actingAs($this->privilegedUser(['users.view']));
        $target = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->assertActionHidden(TestAction::make('deactivate')->table($target));
    }

    public function test_user_without_users_delete_permission_does_not_see_the_delete_action(): void
    {
        $this->actingAs($this->privilegedUser(['users.view', 'users.update']));
        $target = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->assertActionHidden(TestAction::make('delete')->table($target));
    }

    public function test_privileged_user_can_delete_a_user_with_no_history(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());
        $target = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('delete')->table($target));

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_a_user_cannot_delete_themselves(): void
    {
        $admin = $this->fullyPrivilegedUser();
        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('delete')->table($admin))
            ->assertNotified();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_the_only_administrator_cannot_be_deleted(): void
    {
        $admin = $this->fullyPrivilegedUser();
        $admin->assignRole(Role::findOrCreate('Administrator'));
        $this->actingAs($this->fullyPrivilegedUser());

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('delete')->table($admin))
            ->assertNotified();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_user_with_audit_history_cannot_be_deleted_only_deactivated(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());
        $target = User::factory()->create();
        activity()->causedBy($target)->log('did something');
        $this->assertTrue($target->fresh()->hasBlockingRelationsForDeletion());

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('delete')->table($target))
            ->assertNotified();

        $this->assertDatabaseHas('users', ['id' => $target->id]);

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('deactivate')->table($target));

        $this->assertFalse($target->fresh()->is_active);
        $this->assertSame(1, Activity::query()->where('causer_id', $target->id)->where('description', 'did something')->count());
    }

    public function test_user_without_history_has_no_blocking_relations(): void
    {
        $this->assertFalse(User::factory()->create()->hasBlockingRelationsForDeletion());
    }

    public function test_deactivated_user_is_rejected_on_next_panel_request(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/painel')->assertOk();

        $user->update(['is_active' => false]);

        $this->actingAs($user->fresh())->get('/painel')->assertForbidden();
    }

    public function test_user_form_and_table_have_no_extra_business_fields(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());

        Livewire::test(CreateUser::class)
            ->assertFormFieldExists('name')
            ->assertFormFieldExists('email')
            ->assertFormFieldExists('password')
            ->assertFormFieldExists('is_active')
            ->assertFormFieldExists('roles');
    }

    public function test_role_filter_labels_are_translated(): void
    {
        $this->actingAs($this->privilegedUser(['users.view']));
        $role = Role::findOrCreate('Administrator');
        User::factory()->create()->assignRole($role);

        Livewire::test(ListUsers::class)
            ->assertSee(__('roles.names.Administrator'));
    }

    public function test_a_user_cannot_deactivate_themselves(): void
    {
        $admin = $this->fullyPrivilegedUser();
        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('deactivate')->table($admin))
            ->assertNotified(__('users.lockout.self_deactivate'));

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_the_last_active_administrator_cannot_be_deactivated(): void
    {
        $admin = User::factory()->create()->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));
        $this->actingAs($this->fullyPrivilegedUser());

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('deactivate')->table($admin))
            ->assertNotified(__('users.lockout.last_administrator_deactivate'));

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_an_administrator_can_be_deactivated_when_another_active_one_exists(): void
    {
        $role = Role::findOrCreate(Role::ADMINISTRATOR);
        $admin = User::factory()->create()->assignRole($role);
        User::factory()->create()->assignRole($role);
        $this->actingAs($this->fullyPrivilegedUser());

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('deactivate')->table($admin));

        $this->assertFalse($admin->fresh()->is_active);
    }

    public function test_administrator_role_cannot_be_removed_from_the_last_active_administrator(): void
    {
        $role = Role::findOrCreate(Role::ADMINISTRATOR);
        $admin = User::factory()->create()->assignRole($role);
        $this->actingAs($admin);

        Livewire::test(EditUser::class, ['record' => $admin->getRouteKey()])
            ->fillForm(['roles' => []])
            ->call('save')
            ->assertNotified(__('users.lockout.last_administrator_role'));

        $this->assertTrue($admin->fresh()->hasRole($role));
    }

    public function test_edit_form_cannot_deactivate_the_last_active_administrator(): void
    {
        $admin = User::factory()->create()->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));
        $this->actingAs(User::factory()->inactive()->create()->assignRole(Role::findOrCreate(Role::ADMINISTRATOR)));

        Livewire::test(EditUser::class, ['record' => $admin->getRouteKey()])
            ->fillForm(['is_active' => false])
            ->call('save')
            ->assertNotified(__('users.lockout.last_administrator_deactivate'));

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_administrator_role_can_be_removed_when_another_active_administrator_exists(): void
    {
        $role = Role::findOrCreate(Role::ADMINISTRATOR);
        $admin = User::factory()->create()->assignRole($role);
        $this->actingAs(User::factory()->create()->assignRole($role));

        Livewire::test(EditUser::class, ['record' => $admin->getRouteKey()])
            ->fillForm(['roles' => []])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertFalse($admin->fresh()->hasRole($role));
    }

    public function test_edit_form_cannot_deactivate_the_acting_user(): void
    {
        $actor = $this->fullyPrivilegedUser();
        $this->actingAs($actor);

        Livewire::test(EditUser::class, ['record' => $actor->getRouteKey()])
            ->fillForm(['is_active' => false])
            ->call('save')
            ->assertNotified(__('users.lockout.self_deactivate'));

        $this->assertTrue($actor->fresh()->is_active);
    }

    public function test_user_with_only_update_permission_cannot_change_another_users_password(): void
    {
        $this->actingAs($this->privilegedUser(['users.view', 'users.update']));
        $target = User::factory()->create(['password' => 'senha-original-1']);

        Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
            ->fillForm(['name' => 'Outro Nome', 'password' => 'nova-senha-9999'])
            ->call('save');

        $this->assertTrue(Hash::check('senha-original-1', $target->fresh()->password));
    }

    public function test_user_with_only_update_permission_cannot_edit_an_administrator(): void
    {
        $this->actingAs($this->privilegedUser(['users.view', 'users.update']));
        $admin = User::factory()->create()->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));

        Livewire::test(EditUser::class, ['record' => $admin->getRouteKey()])->assertForbidden();
    }

    public function test_privileged_user_creates_a_customer_account_for_a_user(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->actingAs($this->privilegedUser(['users.view', 'users.manage-roles']));
        $target = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->callAction(
                TestAction::make('createAccount')->table($target),
                data: ['account_name' => 'Acme Marketing'],
            )
            ->assertHasNoFormErrors()
            ->assertNotified(__('users.notifications.account_created'));

        $account = Account::query()->sole();
        $this->assertSame('Acme Marketing', $account->name);
        $this->assertDatabaseHas('account_user', [
            'account_id' => $account->id,
            'user_id' => $target->id,
            'role' => AccountRole::Owner->value,
        ]);
        $this->assertTrue($target->fresh()->hasRole(Role::CUSTOMER));
    }

    public function test_create_customer_account_requires_an_account_name(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->actingAs($this->privilegedUser(['users.view', 'users.manage-roles']));
        $target = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->callAction(
                TestAction::make('createAccount')->table($target),
                data: ['account_name' => ''],
            )
            ->assertHasFormErrors(['account_name' => 'required']);

        $this->assertSame(0, Account::count());
    }

    public function test_create_customer_account_action_is_hidden_for_a_user_who_already_has_one(): void
    {
        $this->actingAs($this->privilegedUser(['users.view', 'users.manage-roles']));
        $customer = User::factory()->create();
        Account::factory()->ownedBy($customer)->create();

        Livewire::test(ListUsers::class)
            ->assertActionHidden(TestAction::make('createAccount')->table($customer));
    }

    public function test_create_customer_account_action_is_hidden_without_users_manage_roles_permission(): void
    {
        $this->actingAs($this->privilegedUser(['users.view', 'users.update']));
        $target = User::factory()->create();

        Livewire::test(ListUsers::class)
            ->assertActionHidden(TestAction::make('createAccount')->table($target));
    }

    public function test_user_who_owns_an_account_cannot_be_deleted(): void
    {
        $this->actingAs($this->fullyPrivilegedUser());
        $customer = User::factory()->create();
        Account::factory()->ownedBy($customer)->create();

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('delete')->table($customer))
            ->assertNotified(__('users.delete_blocked.has_relations_title'));

        $this->assertModelExists($customer);
    }
}
