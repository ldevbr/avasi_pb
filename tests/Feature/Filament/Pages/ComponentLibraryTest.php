<?php

namespace Tests\Feature\Filament\Pages;

use App\Actions\CreateAccountForUser;
use App\Filament\Pages\ComponentLibrary;
use App\Models\Role;
use App\Models\SavedBlock;
use App\Models\User;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Tests\Concerns\MakesComponentFixtures;
use Tests\TestCase;

class ComponentLibraryTest extends TestCase
{
    use LazilyRefreshDatabase, MakesComponentFixtures;

    private function actingAsCustomer(): User
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer);

        return $customer;
    }

    public function test_customer_browses_the_catalog_under_the_library_group(): void
    {
        $this->actingAsCustomer();
        $this->useComponentFixtures();
        $this->makeType('hero');
        $this->makeLayout('hero.split', ['label' => 'components.items.hero_image_right']);

        $response = $this->get(ComponentLibrary::getUrl());

        $response->assertOk();
        $response->assertSee(__('components.items.hero_image_right'), false);
        $response->assertSeeInOrder([__('navigation.groups.library'), __('components.library.navigation')]);
    }

    public function test_saved_block_can_be_deleted(): void
    {
        $this->actingAsCustomer();
        $saved = SavedBlock::query()->create([
            'name' => 'Hero BF',
            'component' => 'hero.centered',
            'block' => BlockData::create(app(ComponentRegistry::class)->get('hero.centered')),
        ]);

        Livewire::test(ComponentLibrary::class)
            ->callAction(TestAction::make('deleteSaved')->arguments(['saved' => $saved->id]))
            ->assertNotified(__('components.saved.deleted'));

        $this->assertModelMissing($saved);
    }

    public function test_administrator_without_an_account_does_not_see_it(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));

        $this->actingAs($admin)->get(ComponentLibrary::getUrl())->assertForbidden();
    }

    public function test_store_uses_the_screenshot_of_a_component_that_has_one(): void
    {
        $this->actingAsCustomer();
        $this->useComponentFixtures();
        $this->makeType('hero');
        $folder = $this->makeLayout('hero.shot');
        $this->makeLayout('hero.live');
        File::put("{$folder}/thumbnail.webp", self::webp());

        $catalog = collect(Livewire::test(ComponentLibrary::class)->instance()->catalog()['components'])->keyBy('key');

        $this->assertNull($catalog['hero.live']['thumbnail']);
        $this->get($catalog['hero.shot']['thumbnail'])
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp');
    }

    public function test_local_option_lists_components_in_review_with_the_review_flag(): void
    {
        $this->actingAsCustomer();
        $this->useComponentFixtures();
        $this->makeType('hero');
        $this->makeLayout('hero.approved');
        $this->makeLayout('hero.generated', ['status' => 'review']);
        config(['platform.show_review_components' => true]);

        $catalog = collect(Livewire::test(ComponentLibrary::class)->instance()->catalog()['components'])->pluck('review', 'key');

        $this->assertSame(['hero.approved' => false, 'hero.generated' => true], $catalog->all());
    }

    public function test_thumbnail_of_a_component_in_review_is_not_served(): void
    {
        $this->actingAsCustomer();
        $this->useComponentFixtures();
        $folder = $this->makeComponent('hero.generated', ['status' => 'review']);
        File::put("{$folder}/thumbnail.webp", self::webp());

        $this->get(route('components.thumbnail', ['component' => 'hero.generated', 'device' => 'desktop']))->assertNotFound();
    }

    private static function webp(): string
    {
        ob_start();
        imagewebp(imagecreatetruecolor(4, 4));

        return (string) ob_get_clean();
    }
}
