<?php

namespace Tests\Feature\Filament\Admin;

use App\Actions\CreateAccountForUser;
use App\Actions\ReviewComponents;
use App\Enums\ComponentReviewStatus;
use App\Filament\Admin\Pages\ComponentReviews;
use App\Models\Role;
use App\Models\User;
use App\PageBuilder\ComponentRegistry;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\File;
use InvalidArgumentException;
use Livewire\Livewire;
use Tests\Concerns\MakesComponentFixtures;
use Tests\TestCase;

class ComponentReviewsTest extends TestCase
{
    use LazilyRefreshDatabase, MakesComponentFixtures;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole(Role::ADMINISTRATOR);
        $this->useComponentFixtures();
        $this->makeComponent('hero.published');
        $this->makeComponent('hero.generated', ['status' => 'review']);
        $this->makeComponent('faq.generated', ['status' => 'review']);
        Filament::setCurrentPanel('admin');
    }

    public function test_approving_puts_the_component_in_the_store(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ComponentReviews::class)
            ->assertSee('hero.generated')
            ->assertDontSee('hero.published')
            ->callAction(TestAction::make('approve')->arguments(['components' => ['hero.generated']]))
            ->assertNotified(__('components.reviews.notifications.approved', ['count' => 1]))
            ->assertDontSee('hero.generated');

        $registry = app(ComponentRegistry::class);
        $this->assertNotNull($registry->find('hero.generated'));
        $this->assertNull($registry->find('faq.generated'));
        $this->assertSame(ComponentReviewStatus::Approved, $registry->reviewStatus($registry->findIncludingReview('hero.generated')));
    }

    public function test_rejecting_the_selection_keeps_them_hidden_and_resetting_makes_them_pending(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ComponentReviews::class)
            ->set('selected', ['hero.generated', 'faq.generated'])
            ->callAction('reject')
            ->assertNotified(__('components.reviews.notifications.rejected', ['count' => 2]))
            ->set('status', 'rejected')
            ->assertSee('faq.generated')
            ->callAction(TestAction::make('reset')->arguments(['components' => ['faq.generated']]));

        $registry = app(ComponentRegistry::class);
        $this->assertNull($registry->find('hero.generated'));
        $this->assertSame(ComponentReviewStatus::Rejected, $registry->reviewStatus($registry->findIncludingReview('hero.generated')));
        $this->assertSame(ComponentReviewStatus::Pending, $registry->reviewStatus($registry->findIncludingReview('faq.generated')));
    }

    public function test_approve_filtered_approves_only_what_the_filters_show(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ComponentReviews::class)
            ->set('category', 'faq')
            ->callAction('approveFiltered');

        $this->assertNotNull(app(ComponentRegistry::class)->find('faq.generated'));
        $this->assertNull(app(ComponentRegistry::class)->find('hero.generated'));
    }

    public function test_published_components_cannot_be_decided(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(ReviewComponents::class)->handle(['hero.published'], ComponentReviewStatus::Rejected, $this->admin);
    }

    public function test_customer_cannot_open_the_review(): void
    {
        $customer = User::factory()->create();
        app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');

        $this->actingAs($customer)->get(ComponentReviews::getUrl(panel: 'admin'))->assertForbidden();
    }

    public function test_reviewer_sees_the_thumbnail_of_a_component_in_review_and_customers_do_not(): void
    {
        $folder = $this->componentFixturesPath().'/hero/generated';
        File::put("{$folder}/thumbnail.webp", 'webp');
        $url = route('components.thumbnail', ['component' => 'hero.generated', 'device' => 'desktop']);

        $this->actingAs($this->admin)->get($url)->assertOk();

        $customer = User::factory()->create();
        app(CreateAccountForUser::class)->handle($customer, 'Conta da Ana');
        $this->actingAs($customer)->get($url)->assertNotFound();
    }
}
