<?php

namespace Tests\Feature\Filament\Resources\Sites;

use App\Actions\CreateAccountForUser;
use App\Filament\Resources\Sites\Pages\EditSiteTheme;
use App\Models\Account;
use App\Models\Site;
use App\Models\User;
use App\PageBuilder\Theme;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditSiteThemeTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function customerSite(): Site
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer);

        return Site::factory()->for($account)->create();
    }

    public function test_customer_saves_the_theme_and_sees_the_generated_css(): void
    {
        $site = $this->customerSite();

        Livewire::test(EditSiteTheme::class, ['record' => $site->getRouteKey()])
            ->assertOk()
            ->assertSee('--c-primary: 79 70 229;', false)
            ->fillForm(['colors.primary' => '#16A34A', 'heading_font' => 'poppins', 'radius' => 'pill'])
            ->assertSee('--c-primary: 22 163 74;', false)
            ->callAction('save')
            ->assertHasNoFormErrors()
            ->assertNotified(__('themes.notifications.saved'));

        $theme = $site->refresh()->theme();
        $this->assertSame('#16A34A', $theme->colors['primary']);
        $this->assertSame('poppins', $theme->headingFont);
        $this->assertSame('pill', $theme->radius);
    }

    public function test_invalid_color_is_refused(): void
    {
        $site = $this->customerSite();

        Livewire::test(EditSiteTheme::class, ['record' => $site->getRouteKey()])
            ->fillForm(['colors.primary' => 'vermelho'])
            ->callAction('save')
            ->assertHasFormErrors(['colors.primary']);

        $this->assertNull($site->themeRecord()->first());
    }

    public function test_reset_restores_the_default_theme(): void
    {
        $site = $this->customerSite();
        $site->themeRecord()->create(['tokens' => ['colors' => ['primary' => '#000000']], 'account_id' => $site->account_id]);

        Livewire::test(EditSiteTheme::class, ['record' => $site->getRouteKey()])
            ->callAction(TestAction::make('reset'));

        $this->assertEquals(Theme::defaults(), $site->refresh()->theme());
    }

    public function test_member_without_theme_permission_cannot_open_it(): void
    {
        $member = User::factory()->create();
        $account = Account::factory()->ownedBy($member)->create();
        $site = Site::factory()->for($account)->create();

        $this->actingAs($member)->get(EditSiteTheme::getUrl(['record' => $site]))->assertForbidden();
    }
}
