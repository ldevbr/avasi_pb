<?php

namespace App\Concerns;

use App\Models\Account;
use App\Support\CurrentAccount;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * For customer models with an `account_id` column (sites, domains, leads...).
 *
 * - Creating fills `account_id` from `App\Support\CurrentAccount` unless one
 *   was set explicitly; without a current account creation fails.
 * - A global scope restricts every query to the current account. With no
 *   current account it matches nothing (fail closed). Code that must cross
 *   accounts on purpose (public site delivery, scheduled jobs, support
 *   screens) removes it explicitly:
 *   `Model::withoutGlobalScope(Model::ACCOUNT_SCOPE)`.
 *
 * `account_id` must not be fillable: Actions set it, never request input.
 * Policies also check the account (see `App\Policies\AccountOwnedPolicy`).
 */
trait BelongsToAccount
{
    /**
     * Name of the global scope, for explicit cross-account queries.
     */
    public const string ACCOUNT_SCOPE = 'account';

    public static function bootBelongsToAccount(): void
    {
        static::addGlobalScope(self::ACCOUNT_SCOPE, function (Builder $query): void {
            $accountId = app(CurrentAccount::class)->id();

            if ($accountId === null) {
                $query->whereRaw('0 = 1');

                return;
            }

            $query->where($query->qualifyColumn('account_id'), $accountId);
        });

        static::creating(function (Model $model): void {
            if ($model->getAttribute('account_id') !== null) {
                return;
            }

            $accountId = app(CurrentAccount::class)->id();

            if ($accountId === null) {
                throw new LogicException(sprintf('Cannot create [%s] without a current account.', $model::class));
            }

            $model->setAttribute('account_id', $accountId);
        });
    }

    /**
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
