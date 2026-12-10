<?php

namespace Tests\Feature\Actions;

use App\Actions\CreateAccountForUser;
use App\Enums\AccountRole;
use App\Enums\AccountStatus;
use App\Models\Account;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use InvalidArgumentException;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class CreateAccountForUserTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creates_an_active_account_owned_by_the_user_with_the_customer_role(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $user = User::factory()->create();

        $account = app(CreateAccountForUser::class)->handle($user, 'Acme Marketing');

        $this->assertSame('Acme Marketing', $account->name);
        $this->assertSame('acme-marketing', $account->slug);
        $this->assertSame(AccountStatus::Active, $account->fresh()->status);
        $this->assertDatabaseHas('account_user', [
            'account_id' => $account->id,
            'user_id' => $user->id,
            'role' => AccountRole::Owner->value,
        ]);
        $this->assertTrue($user->fresh()->hasRole(Role::CUSTOMER));
    }

    public function test_slug_gets_a_numeric_suffix_when_already_taken(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        Account::factory()->create(['slug' => 'acme']);
        Account::factory()->create(['slug' => 'acme-2']);

        $account = app(CreateAccountForUser::class)->handle(User::factory()->create(), 'Acme');

        $this->assertSame('acme-3', $account->slug);
    }

    public function test_name_without_slug_characters_falls_back_to_a_generic_slug(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $account = app(CreateAccountForUser::class)->handle(User::factory()->create(), '★★★');

        $this->assertSame('account', $account->slug);
    }

    public function test_rejects_a_user_who_already_has_an_account(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $user = User::factory()->create();
        Account::factory()->ownedBy($user)->create();

        try {
            app(CreateAccountForUser::class)->handle($user, 'Second account');
            $this->fail('A second account should not be created.');
        } catch (InvalidArgumentException) {
            $this->assertSame(1, Account::count());
            $this->assertFalse($user->fresh()->hasRole(Role::CUSTOMER));
        }
    }

    public function test_rejects_a_blank_name(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $user = User::factory()->create();

        try {
            app(CreateAccountForUser::class)->handle($user, '   ');
            $this->fail('An account without a name should not be created.');
        } catch (InvalidArgumentException) {
            $this->assertSame(0, Account::count());
        }
    }

    public function test_records_the_creation_in_the_audit_log(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $account = app(CreateAccountForUser::class)->handle(User::factory()->create(), 'Acme');

        $activity = Activity::query()->where('log_name', 'account')->sole();
        $this->assertSame('created', $activity->event);
        $this->assertTrue($account->is($activity->subject));
        $this->assertTrue($admin->is($activity->causer));
    }
}
