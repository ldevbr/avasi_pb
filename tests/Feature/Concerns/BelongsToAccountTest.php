<?php

namespace Tests\Feature\Concerns;

use App\Models\Account;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use LogicException;
use Tests\Fixtures\AccountOwnedRecord;
use Tests\TestCase;

class BelongsToAccountTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        AccountOwnedRecord::createTable();
    }

    /**
     * Create a record owned by `$account` without going through the current
     * account, as a different tenant's data would exist.
     */
    private function recordOf(Account $account, string $name): AccountOwnedRecord
    {
        $record = new AccountOwnedRecord(['name' => $name]);
        $record->account_id = $account->id;
        $record->save();

        return $record;
    }

    public function test_creating_fills_the_account_from_the_current_account(): void
    {
        $account = Account::factory()->create();
        app(CurrentAccount::class)->set($account);

        $record = AccountOwnedRecord::create(['name' => 'Landing']);

        $this->assertSame($account->id, $record->account_id);
        $this->assertTrue($account->is($record->account));
    }

    public function test_creating_keeps_an_explicitly_given_account(): void
    {
        $other = Account::factory()->create();
        app(CurrentAccount::class)->set(Account::factory()->create());

        $record = $this->recordOf($other, 'Support copy');

        $this->assertSame($other->id, $record->account_id);
    }

    public function test_creating_without_a_current_account_is_rejected(): void
    {
        try {
            AccountOwnedRecord::create(['name' => 'Orphan']);
            $this->fail('A record without an account should not be created.');
        } catch (LogicException) {
            $this->assertSame(0, AccountOwnedRecord::withoutGlobalScope(AccountOwnedRecord::ACCOUNT_SCOPE)->count());
        }
    }

    public function test_queries_only_return_records_of_the_current_account(): void
    {
        $mine = Account::factory()->create();
        $theirs = Account::factory()->create();
        $own = $this->recordOf($mine, 'Mine');
        $foreign = $this->recordOf($theirs, 'Theirs');

        app(CurrentAccount::class)->set($mine);

        $this->assertSame([$own->id], AccountOwnedRecord::pluck('id')->all());
        $this->assertNull(AccountOwnedRecord::find($foreign->id));
    }

    public function test_queries_return_nothing_without_a_current_account(): void
    {
        $this->recordOf(Account::factory()->create(), 'Somebody else');

        $this->assertSame(0, AccountOwnedRecord::count());
    }

    public function test_removing_the_scope_explicitly_reaches_every_account(): void
    {
        $mine = Account::factory()->create();
        $this->recordOf($mine, 'Mine');
        $this->recordOf(Account::factory()->create(), 'Theirs');
        app(CurrentAccount::class)->set($mine);

        $count = AccountOwnedRecord::withoutGlobalScope(AccountOwnedRecord::ACCOUNT_SCOPE)->count();

        $this->assertSame(2, $count);
    }
}
