<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CurrentAccountSidebarTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_customer_sees_their_account_name_at_the_top_of_the_menu(): void
    {
        $customer = User::factory()->create();
        Account::factory()->ownedBy($customer)->create(['name' => 'Acme Marketing']);

        $response = $this->actingAs($customer)->get('/painel');

        $response->assertOk();
        $response->assertSeeInOrder(['data-current-account', __('navigation.current_account'), 'Acme Marketing'], false);
    }

    public function test_account_name_is_escaped(): void
    {
        $customer = User::factory()->create();
        Account::factory()->ownedBy($customer)->create(['name' => '<script>alert(1)</script> Acme']);

        $response = $this->actingAs($customer)->get('/painel');

        $response->assertOk();
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt; Acme', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_user_without_an_account_sees_no_account_in_the_menu(): void
    {
        $response = $this->actingAs(User::factory()->create())->get('/painel');

        $response->assertOk();
        $response->assertDontSee('data-current-account', false);
    }
}
