<?php

namespace Tests\Feature\Filament\Resources\Contexts;

use App\Actions\CreateAccountForUser;
use App\Actions\CreateForm;
use App\Enums\ContextEntryKind;
use App\Enums\ContextType;
use App\Filament\Resources\Contexts\Pages\ListContexts;
use App\Filament\Resources\Contexts\Pages\ViewContext;
use App\Filament\Resources\Sites\Pages\EditSiteForm;
use App\Filament\Resources\Sites\Pages\ManageSitePages;
use App\Livewire\ContextEntriesTable;
use App\Models\Context;
use App\Models\Page;
use App\Models\Site;
use App\Models\User;
use App\Support\CurrentAccount;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\CreatesContexts;
use Tests\TestCase;

class ContextResourceTest extends TestCase
{
    use CreatesContexts, LazilyRefreshDatabase;

    /**
     * A logged-in customer with the tree Escola Fluent › Inglês básico.
     *
     * @return array{0: Context, 1: Context}
     */
    private function customerTree(): array
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($customer, 'Agência Luís');
        $tree = $this->companyAndProduct($account);
        app(CurrentAccount::class)->clear();
        $this->actingAs($customer);

        return $tree;
    }

    public function test_tree_lists_children_under_their_parent(): void
    {
        [$company, $product] = $this->customerTree();

        $this->get(ListContexts::getUrl())->assertOk()->assertSeeInOrder(['Escola Fluent', 'Inglês básico']);
        $this->get(ViewContext::getUrl(['record' => $product]))
            ->assertOk()
            ->assertSee(__('contexts.inherits_from', ['name' => 'Escola Fluent']))
            ->assertSee(__('contexts.actions.resolved'));
    }

    public function test_new_context_and_child_are_created_in_the_account(): void
    {
        [$company] = $this->customerTree();

        Livewire::test(ListContexts::class)
            ->callAction('createContext', data: ['name' => 'Agência Luís', 'type' => ContextType::Company->value])
            ->assertHasNoFormErrors();

        Livewire::test(ViewContext::class, ['record' => $company->getRouteKey()])
            ->callAction('addChild', data: ['name' => 'Inglês para negócios', 'type' => ContextType::Product->value])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('contexts', ['name' => 'Agência Luís', 'parent_id' => null, 'account_id' => $company->account_id]);
        $this->assertDatabaseHas('contexts', ['name' => 'Inglês para negócios', 'parent_id' => $company->id]);
    }

    public function test_child_sees_inherited_rows_and_can_hide_them_here(): void
    {
        [$company, $product] = $this->customerTree();
        $alfa = $this->entryIn($company, ContextEntryKind::Competitor, ['name' => 'Curso Alfa', 'website' => 'alfa.com.br']);
        app(CurrentAccount::class)->clear();

        $table = Livewire::test(ContextEntriesTable::class, ['contextId' => $product->id, 'kind' => 'competitor'])
            ->assertCanSeeTableRecords([$alfa])
            ->assertSee(__('contexts.inherited_short', ['name' => 'Escola Fluent']))
            ->assertTableActionHidden('edit', $alfa)
            ->callTableAction('hide', $alfa)
            ->assertSee(__('contexts.entries.hidden_here', ['name' => 'Escola Fluent']));

        $table->callAction(TestAction::make('create')->table(), data: ['data' => ['name' => 'Inglês Express', 'price' => 'R$ 297']])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('context_exclusions', ['context_id' => $product->id, 'context_entry_id' => $alfa->id]);
        $this->assertSame('Inglês Express', $product->entries()->sole()->title());
    }

    public function test_segmentation_is_saved_and_inherited_values_are_marked(): void
    {
        [$company, $product] = $this->customerTree();
        $company->update(['country' => 'BR']);

        Livewire::test(ViewContext::class, ['record' => $product->getRouteKey()])
            ->assertSee(__('contexts.inherited_short', ['name' => 'Escola Fluent']))
            ->callAction(TestAction::make('editSegmentation')->schemaComponent('segmentation', schema: 'content'), data: ['niche' => 'Educação › Idiomas', 'ticket' => 'medium', 'platforms' => ['meta', 'youtube']])
            ->assertHasNoFormErrors();

        $product->refresh();
        $this->assertSame(['Educação › Idiomas', 'medium', ['meta', 'youtube'], null], [$product->niche, $product->ticket, $product->platforms, $product->country]);
    }

    public function test_page_links_contexts_from_the_pages_table(): void
    {
        [$company, $product] = $this->customerTree();
        $site = Site::factory()->for($company->account)->create();
        $page = Page::factory()->for($site)->create();
        app(CurrentAccount::class)->clear();

        Livewire::test(ManageSitePages::class, ['record' => $site->getRouteKey()])
            ->callAction(TestAction::make('linkContexts')->table($page), data: ['contexts' => [$product->id]])
            ->assertHasNoFormErrors();

        $this->assertSame([$product->id], $page->contexts()->pluck('contexts.id')->all());
    }

    public function test_form_editor_links_contexts_to_the_form(): void
    {
        [$company, $product] = $this->customerTree();
        $site = Site::factory()->for($company->account)->create();
        app(CurrentAccount::class)->set($company->account);
        $form = app(CreateForm::class)->handle($site, 'Matrícula');
        app(CurrentAccount::class)->clear();

        Livewire::test(EditSiteForm::class, ['record' => $site->getRouteKey(), 'form' => $form->id])
            ->callAction('linkContexts', data: ['contexts' => [$company->id]])
            ->assertHasNoFormErrors();

        $this->assertSame([$company->id], $form->contexts()->pluck('contexts.id')->all());
    }

    public function test_contexts_of_another_account_are_not_found(): void
    {
        $this->customerTree();
        $foreign = Context::factory()->create();
        app(CurrentAccount::class)->clear();

        $this->get(ViewContext::getUrl(['record' => $foreign]))->assertNotFound();
    }
}
