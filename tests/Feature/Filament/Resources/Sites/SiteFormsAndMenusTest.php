<?php

namespace Tests\Feature\Filament\Resources\Sites;

use App\Actions\CreateAccountForUser;
use App\Filament\Resources\Sites\Pages\EditSiteForm;
use App\Filament\Resources\Sites\Pages\ManageSiteForms;
use App\Filament\Resources\Sites\Pages\ManageSiteMenus;
use App\Models\Form;
use App\Models\Menu;
use App\Models\Site;
use App\Models\User;
use App\Support\CurrentAccount;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\CreatesForms;
use Tests\TestCase;

class SiteFormsAndMenusTest extends TestCase
{
    use CreatesForms, LazilyRefreshDatabase;

    private function customerSite(): Site
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer);

        return Site::factory()->for($account)->create();
    }

    public function test_customer_creates_a_menu_and_edits_its_items(): void
    {
        $site = $this->customerSite();

        Livewire::test(ManageSiteMenus::class, ['record' => $site->getRouteKey()])
            ->callAction(TestAction::make('createMenu')->table(), data: ['name' => 'Menu principal'])
            ->assertNotified(__('menus.notifications.created'));

        $menu = Menu::query()->sole();

        Livewire::test(ManageSiteMenus::class, ['record' => $site->getRouteKey()])
            ->callAction(TestAction::make('items')->table($menu), data: ['items' => [
                ['label' => 'Depoimentos', 'link_type' => 'anchor', 'anchor' => 'depoimentos', 'style' => 'link', 'show_desktop' => true, 'show_mobile' => true, 'children' => []],
            ]])
            ->assertHasNoFormErrors();

        $this->assertSame('depoimentos', $menu->items()->sole()->anchor);
    }

    public function test_new_form_opens_its_editor_and_saves_rules(): void
    {
        $site = $this->customerSite();

        Livewire::test(ManageSiteForms::class, ['record' => $site->getRouteKey()])
            ->callAction(TestAction::make('createForm')->table(), data: ['name' => 'Matrícula'])
            ->assertRedirect(EditSiteForm::getUrl(['record' => $site, 'form' => Form::query()->sole()->id]));

        $form = Form::query()->sole();
        $rule = $this->rule([['field:email', 'contains', 'teste']], [['block', 'E-mail de teste']]);

        Livewire::test(EditSiteForm::class, ['record' => $site->getRouteKey(), 'form' => $form->id])
            ->assertOk()
            ->set('data.rules', [$rule])
            ->call('save')
            ->assertNotified(__('forms.notifications.saved'));

        $this->assertSame('E-mail de teste', $form->refresh()->rules[0]['actions'][0]['value']);
    }

    public function test_internal_webhook_address_is_refused(): void
    {
        $site = $this->customerSite();
        $form = $this->formWith(site: $site);
        app(CurrentAccount::class)->clear();

        Livewire::test(EditSiteForm::class, ['record' => $site->getRouteKey(), 'form' => $form->id])
            ->set('data.settings.webhook_url', 'http://localhost:9000/hook')
            ->call('save')
            ->assertHasErrors(['data.settings.webhook_url']);

        $this->assertNull($form->refresh()->resolvedSettings()['webhook_url']);
    }

    public function test_forms_of_another_account_are_not_found(): void
    {
        $this->customerSite();
        $foreignForm = $this->formWith();
        app(CurrentAccount::class)->clear();

        $this->get(EditSiteForm::getUrl(['record' => $foreignForm->site_id, 'form' => $foreignForm->id]))->assertNotFound();
    }
}
