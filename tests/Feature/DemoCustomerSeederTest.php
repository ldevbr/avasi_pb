<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Site;
use App\Models\User;
use Database\Seeders\DemoCustomerSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoCustomerSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_it_creates_a_customer_with_an_account_a_site_and_a_home_page(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(DemoCustomerSeeder::class);

        $customer = User::query()->where('email', DemoCustomerSeeder::EMAIL)->firstOrFail();
        $site = Site::withoutGlobalScope(Site::ACCOUNT_SCOPE)->where('account_id', $customer->currentAccount()->id)->sole();

        $this->assertTrue(Hash::check('cliente', $customer->password));
        $this->assertTrue($customer->can('components.view'));
        $this->assertTrue(Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)->where('site_id', $site->id)->sole()->is_home);
    }

    public function test_running_it_again_creates_nothing_new(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(DemoCustomerSeeder::class);
        $this->seed(DemoCustomerSeeder::class);

        $this->assertSame(1, User::query()->where('email', DemoCustomerSeeder::EMAIL)->count());
        $this->assertSame(1, Site::withoutGlobalScope(Site::ACCOUNT_SCOPE)->count());
        $this->assertSame(1, Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)->count());
    }
}
