<?php

namespace Tests\Feature\Actions;

use App\Actions\AddCreative;
use App\Actions\StartCreativeSearch;
use App\Contracts\CreativeLibrary;
use App\Enums\CreativeSearchStatus;
use App\Enums\CreativeSource;
use App\Models\Creative;
use App\Models\User;
use App\Notifications\CreativeSearchCompleted;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\Concerns\CreatesContexts;
use Tests\TestCase;

class CatalogSearchResultsTest extends TestCase
{
    use CreatesContexts, LazilyRefreshDatabase;

    /**
     * @param  list<array<string, mixed>>  $results
     */
    private function fakeLibrary(array $results): void
    {
        $this->app->instance(CreativeLibrary::class, new class($results) implements CreativeLibrary
        {
            /**
             * @param  list<array<string, mixed>>  $results
             */
            public function __construct(private array $results) {}

            public function isConfigured(): bool
            {
                return true;
            }

            public function search(string $term, string $country, ?string $platform, bool $activeOnly): array
            {
                return $this->results;
            }
        });
    }

    private function customer(): User
    {
        $this->seed(RoleAndPermissionSeeder::class);

        return User::factory()->create()->assignRole('Customer');
    }

    public function test_search_catalogues_new_ads_and_never_brings_back_known_or_discarded_ones(): void
    {
        Notification::fake();
        [$company, $product] = $this->companyAndProduct();
        Creative::factory()->for($company)->discarded()->create(['account_id' => $company->account_id, 'external_id' => '111']);
        Creative::factory()->for($company)->create(['account_id' => $company->account_id, 'external_id' => '222']);
        $this->fakeLibrary([
            ['external_id' => '111', 'advertiser' => 'Curso Alfa'],
            ['external_id' => '222', 'advertiser' => 'Talk Já'],
            ['external_id' => '333', 'advertiser' => 'Inglês Express', 'body' => 'Básico em 90 dias', 'link' => 'javascript:alert(1)'],
            ['external_id' => '444', 'advertiser' => 'Inglês Express', 'body' => 'Últimas vagas', 'platforms' => ['instagram', 'orkut']],
        ]);
        $user = $this->customer();

        $search = app(StartCreativeSearch::class)->handle($product, $user, ['term' => 'curso de inglês', 'country' => 'br', 'active_only' => true]);

        $search->refresh();
        $this->assertSame(CreativeSearchStatus::Completed, $search->status);
        $this->assertSame([1, 2], [$search->new_count, $search->known_count]);
        $this->assertSame(3, Creative::withoutGlobalScopes()->count());
        $new = Creative::withoutGlobalScopes()->where('external_id', '444')->sole();
        $this->assertSame([$product->id, $search->id, ['instagram']], [$new->context_id, $new->creative_search_id, $new->platforms]);
        $this->assertNotNull(Creative::withoutGlobalScopes()->where('external_id', '111')->value('discarded_at'));
        Notification::assertSentTo($user, CreativeSearchCompleted::class);
    }

    public function test_unsafe_media_links_are_dropped_but_the_ad_is_catalogued(): void
    {
        Notification::fake();
        [, $product] = $this->companyAndProduct();
        $this->fakeLibrary([
            ['external_id' => '555', 'advertiser' => 'Curso Alfa', 'image_url' => 'http://scontent.xx.fbcdn.net/capa.jpg', 'video_url' => 'https://video.xx.fbcdn.net/aula.mp4'],
            ['external_id' => '666', 'advertiser' => 'Talk Já', 'image_url' => 'https://scontent.xx.fbcdn.net/capa.jpg', 'video_url' => 'javascript:alert(1)'],
        ]);

        app(StartCreativeSearch::class)->handle($product, $this->customer(), ['term' => 'curso de inglês', 'country' => 'br']);

        $this->assertSame([
            '555' => [null, 'https://video.xx.fbcdn.net/aula.mp4'],
            '666' => ['https://scontent.xx.fbcdn.net/capa.jpg', null],
        ], Creative::withoutGlobalScopes()->orderBy('external_id')->get()->mapWithKeys(fn (Creative $creative): array => [$creative->external_id => [$creative->image_url, $creative->video_url]])->all());
    }

    public function test_search_is_refused_without_a_provider(): void
    {
        [, $product] = $this->companyAndProduct();

        $this->expectException(HttpException::class);

        app(StartCreativeSearch::class)->handle($product, $this->customer(), ['term' => 'curso', 'country' => 'BR']);
    }

    public function test_manual_creative_refuses_unsafe_links_and_duplicates(): void
    {
        [, $product] = $this->companyAndProduct();
        $data = ['advertiser' => 'Curso Alfa', 'external_id' => '987', 'details_url' => 'https://www.facebook.com/ads/library/?id=987'];

        $creative = app(AddCreative::class)->handle($product, $data);
        $this->assertSame(CreativeSource::Manual, $creative->source);

        try {
            app(AddCreative::class)->handle($product, ['advertiser' => 'X', 'link' => 'javascript:alert(1)']);
            $this->fail('An unsafe link must be refused.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('link', $exception->errors());
        }

        $this->expectException(ValidationException::class);
        app(AddCreative::class)->handle($product, $data);
    }
}
