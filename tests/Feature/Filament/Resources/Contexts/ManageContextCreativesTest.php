<?php

namespace Tests\Feature\Filament\Resources\Contexts;

use App\Actions\CreateAccountForUser;
use App\Contracts\CreativeLibrary;
use App\Enums\CreativeOwner;
use App\Filament\Resources\Contexts\Pages\ManageContextCreatives;
use App\Jobs\SearchCreatives;
use App\Models\Context;
use App\Models\Creative;
use App\Models\User;
use App\Support\CurrentAccount;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\Concerns\CreatesContexts;
use Tests\TestCase;

class ManageContextCreativesTest extends TestCase
{
    use CreatesContexts, LazilyRefreshDatabase;

    private function customerProduct(): Context
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $customer = User::factory()->create();
        $account = app(CreateAccountForUser::class)->handle($customer, 'Agência Luís');
        [, $product] = $this->companyAndProduct($account);
        app(CurrentAccount::class)->clear();
        $this->actingAs($customer);

        return $product;
    }

    private function screen(Context $context): mixed
    {
        return Livewire::test(ManageContextCreatives::class, ['record' => $context->getRouteKey()]);
    }

    public function test_manual_creative_is_catalogued_and_shown_as_a_card(): void
    {
        $product = $this->customerProduct();

        $this->screen($product)
            ->callAction('addCreative', data: [
                'advertiser' => 'Curso Alfa',
                'body' => 'Do zero à entrevista em inglês em 12 meses.',
                'link' => 'https://alfa.com.br/oferta',
                'headline' => 'Fluência em 12 meses',
                'cta' => 'Saiba mais',
                'owner' => CreativeOwner::Competitor->value,
                'hook' => 'promessa',
                'angle' => 'transformação',
            ])
            ->assertHasNoFormErrors();

        $this->get(ManageContextCreatives::getUrl(['record' => $product]))
            ->assertOk()
            ->assertSee('ALFA.COM.BR')
            ->assertSee(__('creatives.angle_badge', ['angle' => 'transformação']));
    }

    public function test_library_cards_show_image_and_video_by_their_links_and_the_whole_copy(): void
    {
        $product = $this->customerProduct();
        $body = str_repeat('Aprenda inglês conversando todos os dias. ', 12).'Garanta sua vaga.';
        Creative::factory()->for($product)->create([
            'account_id' => $product->account_id,
            'body' => $body,
            'image_url' => 'https://scontent.xx.fbcdn.net/v/anuncio.jpg?oh=abc&oe=6B228037',
        ]);
        Creative::factory()->for($product)->create([
            'account_id' => $product->account_id,
            'media_type' => 'video',
            'image_url' => 'https://scontent.xx.fbcdn.net/v/capa.jpg',
            'video_url' => 'https://video.xx.fbcdn.net/v/aula.mp4',
        ]);

        $this->get(ManageContextCreatives::getUrl(['record' => $product]))
            ->assertOk()
            ->assertSee('src="https://scontent.xx.fbcdn.net/v/anuncio.jpg?oh=abc&amp;oe=6B228037"', escape: false)
            ->assertSee('src=&quot;https://video.xx.fbcdn.net/v/aula.mp4&quot; poster=&quot;https://scontent.xx.fbcdn.net/v/capa.jpg&quot;', escape: false)
            ->assertSee('Garanta sua vaga.')
            ->assertSee(__('creatives.see_more'));
    }

    public function test_removing_discards_and_restoring_brings_it_back(): void
    {
        $product = $this->customerProduct();
        $creative = Creative::factory()->for($product)->create(['account_id' => $product->account_id]);

        $this->screen($product)
            ->callAction(TestAction::make('reference')->table($creative))
            ->callAction(TestAction::make('discard')->table($creative), data: ['reason' => 'Fora do nicho'])
            ->assertCanNotSeeTableRecords([$creative])
            ->set('activeTab', 'discarded')
            ->assertCanSeeTableRecords([$creative])
            ->callAction(TestAction::make('restore')->table($creative));

        $creative->refresh();
        $this->assertNull($creative->discarded_at);
        $this->assertFalse($creative->is_reference);
    }

    public function test_library_search_appears_only_with_a_provider(): void
    {
        Queue::fake();
        $product = $this->customerProduct();

        $this->screen($product)->assertActionHidden('search');

        $this->app->instance(CreativeLibrary::class, new class implements CreativeLibrary
        {
            public function isConfigured(): bool
            {
                return true;
            }

            public function search(string $term, string $country, ?string $platform, bool $activeOnly): array
            {
                return [];
            }
        });

        $this->screen($product)
            ->assertActionVisible('search')
            ->callAction('search', data: ['term' => 'curso de inglês', 'country' => 'BR', 'active_only' => true])
            ->assertHasNoFormErrors();

        Queue::assertPushed(SearchCreatives::class);
    }

    public function test_creatives_of_another_account_context_are_not_found(): void
    {
        $this->customerProduct();
        $foreign = Context::factory()->create();
        app(CurrentAccount::class)->clear();

        $this->get(ManageContextCreatives::getUrl(['record' => $foreign]))->assertNotFound();
    }
}
