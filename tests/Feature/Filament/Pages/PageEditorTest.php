<?php

namespace Tests\Feature\Filament\Pages;

use App\Actions\CreateAccountForUser;
use App\Enums\PageVersionStatus;
use App\Filament\Pages\PageEditor;
use App\Models\Page;
use App\Models\Site;
use App\Models\User;
use App\Support\CurrentAccount;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\CreatesPages;
use Tests\Concerns\MakesComponentFixtures;
use Tests\TestCase;

class PageEditorTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase, MakesComponentFixtures;

    private User $customer;

    /**
     * A page of a logged-in customer with the given draft blocks.
     *
     * @param  list<array<string, mixed>>  $blocks
     */
    private function customerPage(array $blocks): Page
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($this->customer, 'Conta da Ana');
        $page = $this->pageWith(draft: $blocks, site: Site::factory()->for($account)->create());
        app(CurrentAccount::class)->clear();
        $this->actingAs($this->customer);

        return $page;
    }

    private function editor(Page $page): mixed
    {
        return Livewire::test(PageEditor::class, ['record' => $page->getKey()]);
    }

    public function test_opens_full_screen_with_the_first_block_selected(): void
    {
        $navigation = $this->makeBlock('navigation.simple');
        $page = $this->customerPage([$navigation, $this->makeBlock('footer.simple')]);

        $this->get(PageEditor::getUrl(['record' => $page]))
            ->assertOk()
            ->assertSee(__('editor.structure.title'))
            ->assertSee('moveBlock(\''.$navigation['id'].'\', 1)', false)
            ->assertDontSee('@js(', false)
            ->assertDontSee('fi-sidebar-nav', false);

        $this->editor($page)
            ->assertSet('selectedBlockId', $navigation['id'])
            ->assertSee(__('components.items.navigation_simple'));
    }

    public function test_editing_a_field_saves_the_draft(): void
    {
        $hero = $this->makeBlock('hero.centered');
        $page = $this->customerPage([$hero]);

        $this->editor($page)
            ->set('blockData.data.title', 'Fale inglês com confiança')
            ->assertHasNoErrors();

        $this->assertSame('Fale inglês com confiança', $this->variantOf($page)->draftVersion->blocks[0]['data']['title']);
    }

    public function test_uploaded_image_is_stored_in_the_site_folder_and_saved_in_the_draft(): void
    {
        Storage::fake('s3-public');
        $page = $this->customerPage([$this->makeBlock('hero.image-right')]);

        $this->editor($page)
            ->set('blockData.data.image.path', UploadedFile::fake()->image('retrato.jpg', 900, 1300))
            ->assertHasNoErrors();

        $path = $this->variantOf($page)->draftVersion->blocks[0]['data']['image']['path'];
        $this->assertStringStartsWith("sites/{$page->site_id}/images/", $path);
        Storage::disk('s3-public')->assertExists($path);
    }

    public function test_custom_block_color_is_saved_and_reset_to_the_theme(): void
    {
        $hero = $this->makeBlock('hero.centered');
        $page = $this->customerPage([$hero]);

        $editor = $this->editor($page)
            ->set('blockData.colors.button_bg.choice', 'custom')
            ->set('blockData.colors.button_bg.hex', '#16a34a');

        $this->assertSame(['hex' => '#16A34A'], $this->variantOf($page)->draftVersion->blocks[0]['colors']['button_bg']);

        $editor->call('resetBlockColors');

        $this->assertSame([], $this->variantOf($page)->draftVersion->blocks[0]['colors']);
    }

    public function test_structure_operations_change_the_draft(): void
    {
        $navigation = $this->makeBlock('navigation.simple');
        $footer = $this->makeBlock('footer.simple');
        $page = $this->customerPage([$navigation, $footer]);

        $editor = $this->editor($page)
            ->call('addComponent', 'hero.centered')
            ->assertNotified();
        $this->assertSame(['navigation.simple', 'hero.centered', 'footer.simple'], $this->draftComponents($page));

        $heroId = $this->variantOf($page)->draftVersion->blocks[1]['id'];
        $editor->assertSet('selectedBlockId', $heroId)
            ->call('moveBlock', $heroId, -1)
            ->call('duplicateBlock', $heroId)
            ->call('toggleHidden', $heroId);
        $this->assertSame(['hero.centered', 'hero.centered', 'navigation.simple', 'footer.simple'], $this->draftComponents($page));
        $this->assertTrue($this->variantOf($page)->draftVersion->blocks[0]['hidden']);

        $editor->callAction(TestAction::make('removeBlock')->arguments(['block' => $heroId]));
        $this->assertSame(['hero.centered', 'navigation.simple', 'footer.simple'], $this->draftComponents($page));
    }

    public function test_change_layout_keeps_the_content(): void
    {
        $hero = $this->makeBlock('hero.image-right', ['data' => ['title' => 'Mantido']]);
        $page = $this->customerPage([$hero]);

        $this->editor($page)->call('replaceComponent', 'hero.centered');

        $block = $this->variantOf($page)->draftVersion->blocks[0];
        $this->assertSame('hero.centered', $block['component']);
        $this->assertSame('Mantido', $block['data']['title']);
    }

    public function test_panel_shows_only_what_the_layout_uses_and_keeps_the_rest(): void
    {
        $hero = $this->makeBlock('hero.center');
        $hero['data']['items'] = [['text' => 'Item guardado']];
        $page = $this->customerPage([$hero]);

        $this->editor($page)
            ->assertFormFieldExists('data.title', 'blockForm')
            ->assertFormFieldDoesNotExist('data.items', 'blockForm')
            ->assertFormFieldDoesNotExist('data.image.path', 'blockForm')
            ->set('blockData.data.title', 'Novo título')
            ->assertHasNoErrors();

        $block = $this->variantOf($page)->draftVersion->blocks[0];
        $this->assertSame('Novo título', $block['data']['title']);
        $this->assertSame([['text' => 'Item guardado']], $block['data']['items']);
    }

    public function test_saving_keeps_the_content_of_a_field_whose_element_is_off(): void
    {
        $hero = $this->makeBlock('hero.split-right', ['elements' => ['badge' => false], 'data' => ['badge' => 'Guardado']]);
        $page = $this->customerPage([$hero]);

        $this->editor($page)
            ->set('blockData.data.title', 'Outro título')
            ->assertHasNoErrors();

        $block = $this->variantOf($page)->draftVersion->blocks[0];
        $this->assertSame('Outro título', $block['data']['title']);
        $this->assertSame('Guardado', $block['data']['badge']);
        $this->assertSame($hero['data']['items'], $block['data']['items']);
    }

    public function test_field_of_an_element_the_layout_does_not_show_stays_visible(): void
    {
        $this->useComponentFixtures();
        $this->makeType('hero', [
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'default' => 'components.samples.hero_title'],
                'photo' => ['type' => 'image', 'label' => 'components.fields.image'],
            ],
            'elements' => ['show_photo' => ['label' => 'components.elements.image', 'default' => false, 'fields' => ['photo']]],
        ]);
        $this->makeLayout('hero.photo', ['uses' => ['title', 'photo']]);
        $page = $this->customerPage([$this->makeBlock('hero.photo')]);

        $this->editor($page)
            ->assertFormFieldIsVisible('data.photo.path', 'blockForm')
            ->assertFormFieldDoesNotExist('elements.show_photo', 'blockForm');
    }

    public function test_store_lists_layouts_with_their_description_and_no_legacy_component(): void
    {
        $page = $this->customerPage([$this->makeBlock('hero.center')]);

        $catalog = collect($this->editor($page)->instance()->storeCatalog()['components'])->keyBy('key');

        $this->assertSame(__('components.descriptions.hero_center'), $catalog['hero.center']['description']);
        $this->assertFalse($catalog->has('hero.centered'));
    }

    public function test_publish_puts_the_draft_on_the_air(): void
    {
        $page = $this->customerPage([$this->makeBlock('hero.centered')]);

        $this->editor($page)
            ->callAction('publish', data: ['when' => 'now', 'note' => 'Primeira versão'])
            ->assertNotified(__('editor.notifications.published'));

        $published = $this->variantOf($page)->publishedVersion;
        $this->assertSame('Primeira versão', $published->note);
        $this->assertSame(PageVersionStatus::Published, $published->status);
        $this->assertNull($this->variantOf($page)->draftVersion);
    }

    public function test_saved_block_goes_to_the_account_library(): void
    {
        $hero = $this->makeBlock('hero.centered');
        $page = $this->customerPage([$hero]);

        $this->editor($page)
            ->callAction(TestAction::make('saveBlock')->arguments(['block' => $hero['id']]), data: ['name' => 'Hero da oferta'])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('saved_blocks', ['name' => 'Hero da oferta', 'component' => 'hero.centered', 'account_id' => $page->account_id]);
    }

    public function test_pages_of_another_account_are_not_found(): void
    {
        $this->customerPage([]);
        $foreign = $this->pageWith();
        app(CurrentAccount::class)->clear();

        $this->get(PageEditor::getUrl(['record' => $foreign]))->assertNotFound();
    }

    public function test_member_without_page_permission_is_forbidden(): void
    {
        $page = $this->pageWith();
        $member = User::factory()->create();
        $page->account->users()->attach($member, ['role' => 'owner']);
        app(CurrentAccount::class)->clear();

        $this->actingAs($member)->get(PageEditor::getUrl(['record' => $page]))->assertForbidden();
    }
}
