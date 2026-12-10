<?php

namespace Tests\Feature\Filament\Resources\Pages;

use App\Actions\CreateAccountForUser;
use App\Enums\PageDeliveryMode;
use App\Enums\PageVariantStatus;
use App\Filament\Pages\PageEditor;
use App\Filament\Resources\Pages\Pages\ManagePageVariants;
use App\Models\Page;
use App\Models\Site;
use App\Models\User;
use App\Support\CurrentAccount;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class ManagePageVariantsTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    private function customerPage(): Page
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $page = $this->pageWith(draft: [$this->makeBlock('hero.centered')], published: [], site: Site::factory()->for($account)->create());
        app(CurrentAccount::class)->clear();
        $this->actingAs($customer);

        return $page;
    }

    private function screen(Page $page): mixed
    {
        return Livewire::test(ManagePageVariants::class, ['record' => $page->getRouteKey()]);
    }

    public function test_new_variant_copies_the_content_and_weights_can_be_split_and_saved(): void
    {
        $page = $this->customerPage();

        $this->screen($page)
            ->callAction(TestAction::make('newFromCopy')->table(), data: ['source' => $this->variantOf($page)->id, 'name' => 'Headline com urgência'])
            ->callAction(TestAction::make('splitEvenly')->table())
            ->set('delivery.mode', PageDeliveryMode::Ab->value)
            ->callAction('saveDelivery')
            ->assertNotified(__('variants.notifications.saved'));

        $variants = $page->variants()->get();
        $this->assertSame(['A', 'B'], $variants->pluck('key')->all());
        $this->assertSame([50, 50], $variants->pluck('weight')->all());
        $this->assertSame('hero.centered', $variants[1]->draftVersion->blocks[0]['component']);
        $this->assertSame(PageDeliveryMode::Ab, $page->refresh()->delivery_mode);
    }

    public function test_promoting_a_variant_gives_it_all_traffic(): void
    {
        $page = $this->customerPage();
        $this->screen($page)->callAction(TestAction::make('newBlank')->table(), data: ['name' => 'B']);
        $b = $page->variants()->where('key', 'B')->sole();

        $this->screen($page)->callAction(TestAction::make('promote')->table($b));

        $this->assertSame(100, $b->refresh()->weight);
        $this->assertSame(PageVariantStatus::Paused, $this->variantOf($page)->status);
    }

    public function test_editor_opens_the_requested_variant(): void
    {
        $page = $this->customerPage();
        $this->screen($page)->callAction(TestAction::make('newBlank')->table(), data: ['name' => 'B']);
        $b = $page->variants()->where('key', 'B')->sole();

        $this->get(PageEditor::getUrl(['record' => $page, 'variant' => $b->id]))->assertOk();
        Livewire::withQueryParams(['variant' => $b->id])->test(PageEditor::class, ['record' => $page->id])->assertSet('variantId', $b->id);
    }
}
