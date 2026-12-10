<?php

namespace App\Support;

use App\Models\Account;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * The account the current request or job works in, read by
 * `App\Concerns\BelongsToAccount` to scope and fill customer records.
 *
 * By default it is the logged-in user's account. Code that runs without a
 * customer session (jobs, public site delivery, tests) sets it explicitly:
 * jobs never depend on the logged-in user, they receive the account id and
 * call `set()`. Registered as a scoped singleton; the HTTP kernel does not
 * flush scoped instances, so the resolved account is cached per user id.
 */
final class CurrentAccount
{
    private ?Account $explicitAccount = null;

    private ?Account $resolvedAccount = null;

    private int|string|null $resolvedForUserId = null;

    /**
     * Use `$account` from now on, whoever is logged in.
     */
    public function set(Account $account): void
    {
        $this->explicitAccount = $account;
    }

    /**
     * Forget any explicit or cached account and go back to resolving the
     * logged-in user's account.
     */
    public function clear(): void
    {
        $this->explicitAccount = null;
        $this->resolvedAccount = null;
        $this->resolvedForUserId = null;
    }

    public function get(): ?Account
    {
        if ($this->explicitAccount !== null) {
            return $this->explicitAccount;
        }

        $user = Auth::user();

        if (! $user instanceof User) {
            return null;
        }

        if ($this->resolvedForUserId !== $user->getKey()) {
            $this->resolvedAccount = $user->currentAccount();
            $this->resolvedForUserId = $user->getKey();
        }

        return $this->resolvedAccount;
    }

    public function id(): ?int
    {
        return $this->get()?->getKey();
    }
}
