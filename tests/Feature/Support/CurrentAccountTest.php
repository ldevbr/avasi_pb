<?php

namespace Tests\Feature\Support;

use App\Models\Account;
use App\Models\User;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CurrentAccountTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_resolves_the_account_of_the_logged_in_user(): void
    {
        $user = User::factory()->create();
        $account = Account::factory()->ownedBy($user)->create();
        $this->actingAs($user);

        $current = app(CurrentAccount::class);

        $this->assertTrue($account->is($current->get()));
        $this->assertSame($account->id, $current->id());
    }

    public function test_returns_no_account_for_guests(): void
    {
        $current = app(CurrentAccount::class);

        $this->assertNull($current->get());
        $this->assertNull($current->id());
    }

    public function test_returns_no_account_for_a_user_without_one(): void
    {
        Account::factory()->ownedBy(User::factory()->create())->create();
        $this->actingAs(User::factory()->create());

        $this->assertNull(app(CurrentAccount::class)->get());
    }

    public function test_explicitly_set_account_wins_over_the_logged_in_user(): void
    {
        $user = User::factory()->create();
        Account::factory()->ownedBy($user)->create();
        $other = Account::factory()->create();
        $this->actingAs($user);

        app(CurrentAccount::class)->set($other);

        $this->assertTrue($other->is(app(CurrentAccount::class)->get()));
    }

    public function test_clearing_falls_back_to_the_logged_in_users_account(): void
    {
        $user = User::factory()->create();
        $own = Account::factory()->ownedBy($user)->create();
        $this->actingAs($user);
        app(CurrentAccount::class)->set(Account::factory()->create());

        app(CurrentAccount::class)->clear();

        $this->assertTrue($own->is(app(CurrentAccount::class)->get()));
    }

    public function test_follows_a_change_of_logged_in_user(): void
    {
        $first = User::factory()->create();
        Account::factory()->ownedBy($first)->create();
        $second = User::factory()->create();
        $secondAccount = Account::factory()->ownedBy($second)->create();
        $this->actingAs($first);
        app(CurrentAccount::class)->get();

        $this->actingAs($second);

        $this->assertTrue($secondAccount->is(app(CurrentAccount::class)->get()));
    }
}
