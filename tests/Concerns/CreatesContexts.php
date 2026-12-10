<?php

namespace Tests\Concerns;

use App\Enums\ContextEntryKind;
use App\Enums\ContextType;
use App\Models\Account;
use App\Models\Context;
use App\Models\ContextEntry;
use App\Support\CurrentAccount;

/**
 * Context trees for tests; the tree's account becomes the current one.
 */
trait CreatesContexts
{
    /**
     * Company "Escola Fluent" with the product "Inglês básico" inside.
     *
     * @return array{0: Context, 1: Context}
     */
    protected function companyAndProduct(?Account $account = null): array
    {
        $account ??= Account::factory()->create();
        app(CurrentAccount::class)->set($account);

        $company = Context::factory()->for($account)->create(['name' => 'Escola Fluent', 'type' => ContextType::Company]);
        $product = Context::factory()->childOf($company)->create(['name' => 'Inglês básico']);

        return [$company, $product];
    }

    /**
     * @param  array<string, string>  $data
     */
    protected function entryIn(Context $context, ContextEntryKind $kind, array $data): ContextEntry
    {
        return ContextEntry::factory()->for($context)->kind($kind, $data)->create(['account_id' => $context->account_id]);
    }
}
