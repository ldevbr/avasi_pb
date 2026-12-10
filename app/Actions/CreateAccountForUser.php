<?php

namespace App\Actions;

use App\Enums\AccountRole;
use App\Enums\AccountStatus;
use App\Models\Account;
use App\Models\Role;
use App\Models\User;
use App\Support\UniqueSlug;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Turns a user into a page builder customer: creates the account, links the
 * user as its owner and grants the `Customer` role (log `account`, event
 * `created`). A person has a single account for now.
 */
class CreateAccountForUser
{
    public function handle(User $user, string $name): Account
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('An account needs a name.');
        }

        if ($user->accounts()->exists()) {
            throw new InvalidArgumentException('The user already belongs to an account.');
        }

        return DB::transaction(function () use ($user, $name): Account {
            $account = Account::query()->create([
                'name' => $name,
                'slug' => UniqueSlug::from($name, 'account', fn (string $slug): bool => Account::query()->where('slug', $slug)->exists()),
                'status' => AccountStatus::Active,
            ]);

            $account->users()->attach($user, ['role' => AccountRole::Owner->value]);
            $user->assignRole(Role::CUSTOMER);

            return $account;
        });
    }
}
