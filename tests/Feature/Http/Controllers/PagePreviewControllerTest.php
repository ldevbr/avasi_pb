<?php

namespace Tests\Feature\Http\Controllers;

use App\Actions\CreateAccountForUser;
use App\Models\Site;
use App\Models\User;
use App\Support\CurrentAccount;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class PagePreviewControllerTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    private function customer(): User
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');

        return $customer;
    }

    public function test_owner_previews_the_draft_with_the_editor_selection_script(): void
    {
        $customer = $this->customer();
        $hero = $this->makeBlock('hero.centered', ['data' => ['title' => 'Ainda em rascunho']]);
        $page = $this->pageWith(draft: [$hero], site: Site::factory()->for($customer->currentAccount())->create());

        $response = $this->actingAs($customer)->get(route('pages.preview', ['page' => $page, 'editor' => 1, 'selected' => $hero['id']]));

        $response->assertOk();
        $response->assertSee('Ainda em rascunho');
        $response->assertSee('pb-select', false);
        $response->assertHeader('X-Robots-Tag', 'noindex');
    }

    public function test_pages_of_another_account_are_not_found(): void
    {
        $customer = $this->customer();
        $foreign = $this->pageWith(draft: [$this->makeBlock('hero.centered')]);
        app(CurrentAccount::class)->clear();

        $this->actingAs($customer)->get(route('pages.preview', ['page' => $foreign]))->assertNotFound();
    }

    public function test_guests_are_sent_to_the_login(): void
    {
        $page = $this->pageWith();

        $this->get(route('pages.preview', ['page' => $page]))->assertRedirect(route('filament.painel.auth.login'));
    }

    public function test_component_preview_renders_the_default_content(): void
    {
        $customer = $this->customer();

        $response = $this->actingAs($customer)->get(route('components.preview', ['component' => 'hero.centered']));

        $response->assertOk();
        $response->assertSee(__('components.samples.hero_title'));
        $this->actingAs($customer)->get(route('components.preview', ['component' => 'hero.unknown']))->assertNotFound();
    }

    public function test_component_preview_needs_the_components_permission(): void
    {
        $member = User::factory()->create();
        $this->pageWith();

        $this->actingAs($member)->get(route('components.preview', ['component' => 'hero.centered']))->assertForbidden();
    }
}
