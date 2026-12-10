<?php

namespace Tests\Feature\Filament\Resources\Sites;

use App\Actions\CreateAccountForUser;
use App\Enums\PageState;
use App\Filament\Pages\PageEditor;
use App\Filament\Resources\Sites\Pages\ManageSitePages;
use App\Models\Site;
use App\Models\User;
use App\Support\CurrentAccount;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class ManageSitePagesTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    private function customerSite(): Site
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer);
        app(CurrentAccount::class)->clear();

        return Site::factory()->for($account)->create(['name' => 'Curso Fluent']);
    }

    private function page(Site $site): mixed
    {
        return Livewire::test(ManageSitePages::class, ['record' => $site->getRouteKey()]);
    }

    public function test_lists_the_pages_of_the_site_with_their_state(): void
    {
        $site = $this->customerSite();
        $published = $this->pageWith(draft: null, published: [], site: $site, attributes: ['path' => '/oferta']);
        $draft = $this->pageWith(site: $site, attributes: ['path' => '/vip']);
        $other = $this->pageWith(site: Site::factory()->for($site->account)->create());
        app(CurrentAccount::class)->clear();

        $this->page($site)
            ->assertOk()
            ->assertCanSeeTableRecords([$published, $draft])
            ->assertCanNotSeeTableRecords([$other])
            ->assertTableColumnStateSet('state', PageState::Published, $published)
            ->assertTableColumnStateSet('state', PageState::Draft, $draft);
    }

    public function test_draft_tab_hides_published_pages(): void
    {
        $site = $this->customerSite();
        $published = $this->pageWith(draft: null, published: [], site: $site);
        $draft = $this->pageWith(site: $site);
        app(CurrentAccount::class)->clear();

        $this->page($site)
            ->set('activeTab', 'draft')
            ->assertCanSeeTableRecords([$draft])
            ->assertCanNotSeeTableRecords([$published]);
    }

    public function test_new_page_is_created_and_opens_the_editor(): void
    {
        $site = $this->customerSite();

        $component = $this->page($site)
            ->callAction(TestAction::make('createPage')->table(), data: ['path' => 'Oferta', 'title' => 'Oferta do curso', 'start' => 'blank'])
            ->assertHasNoFormErrors();

        $page = $site->pages()->sole();
        $this->assertSame('/oferta', $page->path);
        $this->assertTrue($page->is_home);
        $component->assertRedirect(PageEditor::getUrl(['record' => $page]));
    }

    public function test_new_page_shows_why_the_address_is_refused(): void
    {
        $site = $this->customerSite();
        $this->pageWith(site: $site, attributes: ['path' => '/oferta']);
        app(CurrentAccount::class)->clear();

        $this->page($site)
            ->callAction(TestAction::make('createPage')->table(), data: ['path' => 'oferta', 'title' => 'Outra', 'start' => 'blank'])
            ->assertHasFormErrors(['path' => [__('pages.validation.path_taken')]]);
    }

    public function test_seo_action_saves_title_description_and_noindex(): void
    {
        $site = $this->customerSite();
        $page = $this->pageWith(site: $site, attributes: ['path' => '/oferta']);
        app(CurrentAccount::class)->clear();

        $this->page($site)
            ->callAction(TestAction::make('seo')->table($page), data: ['path' => '/oferta', 'title' => 'Novo título', 'meta_description' => 'Descrição', 'noindex' => true])
            ->assertHasNoFormErrors();

        $page->refresh();
        $this->assertSame('Novo título', $page->title);
        $this->assertSame('Descrição', $page->meta_description);
        $this->assertTrue($page->noindex);
    }

    public function test_page_actions_set_home_duplicate_unpublish_and_delete(): void
    {
        $site = $this->customerSite();
        $home = $this->pageWith(site: $site, attributes: ['is_home' => true, 'path' => '/inicio']);
        $offer = $this->pageWith(draft: null, published: [], site: $site, attributes: ['path' => '/oferta']);
        app(CurrentAccount::class)->clear();

        $this->page($site)->callAction(TestAction::make('setHome')->table($offer));
        $this->assertTrue($offer->refresh()->is_home);
        $this->assertFalse($home->refresh()->is_home);

        $this->page($site)->callAction(TestAction::make('duplicate')->table($offer));
        $this->assertTrue($site->pages()->where('path', '/oferta-2')->exists());

        $this->page($site)->callAction(TestAction::make('unpublish')->table($offer));
        $this->assertSame(PageState::Draft, $offer->refresh()->state());

        $this->page($site)->callAction(TestAction::make('delete')->table($home));
        $this->assertModelMissing($home);
    }

    public function test_pages_of_another_account_are_not_found(): void
    {
        $this->customerSite();
        $foreign = Site::factory()->create();

        $this->get(ManageSitePages::getUrl(['record' => $foreign]))->assertNotFound();
    }
}
