<?php

namespace Database\Seeders;

use App\Actions\CreateAccountForUser;
use App\Actions\CreatePage;
use App\Actions\CreateSite;
use App\Models\Site;
use App\Models\User;
use App\Support\CurrentAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoCustomerSeeder extends Seeder
{
    public const string EMAIL = 'cliente@cliente.com';

    /**
     * Local test customer with an account, a site and a home page, to try the
     * panel, the component store and the editor in the browser (also the
     * components in review of the component operator). DatabaseSeeder only
     * runs it in the local environment. Re-running never duplicates anything
     * and the password is only set when the user is created.
     */
    public function run(CreateAccountForUser $createAccount, CreateSite $createSite, CreatePage $createPage, CurrentAccount $currentAccount): void
    {
        $customer = User::firstOrCreate(
            ['email' => self::EMAIL],
            [
                'name' => 'Cliente de teste',
                'password' => Hash::make('cliente'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $account = $customer->currentAccount() ?? $createAccount->handle($customer, 'Conta de teste');
        $currentAccount->set($account);

        $site = Site::query()->oldest('id')->first() ?? $createSite->handle('Site de teste');

        if (! $site->pages()->exists()) {
            $createPage->handle($site, 'inicio', 'Página inicial', actor: $customer);
        }

        $currentAccount->clear();
    }
}
