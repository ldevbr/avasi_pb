<?php

namespace Tests\Feature\Policies;

use App\Models\Account;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\AccountOwnedRecord;
use Tests\Fixtures\AccountOwnedRecordPolicy;
use Tests\TestCase;

class AccountOwnedPolicyTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        AccountOwnedRecord::createTable();
        Gate::policy(AccountOwnedRecord::class, AccountOwnedRecordPolicy::class);
    }

    /**
     * A member of a fresh account holding the given `sites.*` permissions.
     *
     * @param  list<string>  $permissions
     */
    private function memberWith(array $permissions): User
    {
        $user = User::factory()->create();
        Account::factory()->ownedBy($user)->create();
        $user->givePermissionTo(array_map(fn (string $name) => Permission::findOrCreate($name), $permissions));

        return $user;
    }

    /**
     * A record owned by `$account`, saved without the current account (as
     * it would be loaded by a direct id lookup that skips the scope).
     */
    private function recordOf(Account $account): AccountOwnedRecord
    {
        $record = new AccountOwnedRecord(['name' => 'Landing']);
        $record->account_id = $account->id;
        $record->save();

        return $record;
    }

    /**
     * @return array<string, array{string}>
     */
    public static function recordAbilities(): array
    {
        return [
            'view' => ['view'],
            'update' => ['update'],
            'delete' => ['delete'],
        ];
    }

    #[DataProvider('recordAbilities')]
    public function test_allows_a_member_with_the_permission_on_their_own_record(string $ability): void
    {
        $user = $this->memberWith(['sites.'.$ability]);
        $record = $this->recordOf($user->currentAccount());

        $this->assertTrue($user->can($ability, $record));
    }

    #[DataProvider('recordAbilities')]
    public function test_denies_a_record_of_another_account_even_with_the_permission(string $ability): void
    {
        $user = $this->memberWith(['sites.'.$ability]);
        $record = $this->recordOf(Account::factory()->create());

        $this->assertFalse($user->can($ability, $record));
    }

    #[DataProvider('recordAbilities')]
    public function test_denies_a_member_without_the_permission_on_their_own_record(string $ability): void
    {
        $user = $this->memberWith([]);
        $record = $this->recordOf($user->currentAccount());

        $this->assertFalse($user->can($ability, $record));
    }

    public function test_listing_and_creating_depend_only_on_the_permission(): void
    {
        $allowed = $this->memberWith(['sites.view', 'sites.create']);
        $denied = $this->memberWith([]);

        $this->assertTrue($allowed->can('viewAny', AccountOwnedRecord::class));
        $this->assertTrue($allowed->can('create', AccountOwnedRecord::class));
        $this->assertFalse($denied->can('viewAny', AccountOwnedRecord::class));
        $this->assertFalse($denied->can('create', AccountOwnedRecord::class));
    }

    public function test_administrator_passes_on_any_account(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));
        $record = $this->recordOf(Account::factory()->create());

        $this->assertTrue($admin->can('update', $record));
    }
}
