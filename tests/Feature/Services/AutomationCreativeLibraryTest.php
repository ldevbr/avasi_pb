<?php

namespace Tests\Feature\Services;

use App\Actions\StartCreativeSearch;
use App\Enums\AutomationTaskStatus;
use App\Enums\CreativeSearchStatus;
use App\Enums\CreativeSearchType;
use App\Models\AutomationTask;
use App\Models\User;
use App\Support\AutomationTypes;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\CreatesContexts;
use Tests\TestCase;

class AutomationCreativeLibraryTest extends TestCase
{
    use CreatesContexts, LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'platform.creative_library' => 'automations',
            'services.automations.url' => 'http://automations.test',
            'services.automations.secret' => 'test-secret',
        ]);
        Http::fake(['automations.test/*' => Http::response(['status' => 'queued'], 202)]);
        $this->seed(RoleAndPermissionSeeder::class);
    }

    #[DataProvider('competitorPages')]
    public function test_competitor_search_hands_the_page_to_the_automation_service(string $input): void
    {
        [, $product] = $this->companyAndProduct();
        $user = User::factory()->create()->assignRole('Customer');

        $search = app(StartCreativeSearch::class)->handle($product, $user, ['search_type' => 'page', 'term' => $input, 'country' => 'br', 'platform' => 'instagram', 'active_only' => false]);

        $search->refresh();
        $this->assertSame([CreativeSearchType::Page, '123456789', CreativeSearchStatus::Running], [$search->search_type, $search->term, $search->status]);
        $task = AutomationTask::withoutGlobalScopes()->sole();
        $this->assertSame([AutomationTypes::ADS_LIBRARY_SEARCH, AutomationTaskStatus::Sent, $product->account_id], [$task->type, $task->status, $task->account_id]);
        $this->assertTrue($task->subject->is($search));
        $this->assertEquals([
            'search_type' => 'page',
            'term' => '123456789',
            'country' => 'BR',
            'platform' => 'instagram',
            'active_only' => false,
            'limit' => 100,
        ], $task->payload);
        Http::assertSentCount(1);
    }

    public static function competitorPages(): array
    {
        return [
            'ad library link' => ['https://www.facebook.com/ads/library/?active_status=active&ad_type=all&country=BR&view_all_page_id=123456789&search_type=page'],
            'page id' => [' 123456789 '],
        ];
    }

    public function test_competitor_search_needs_a_page_id(): void
    {
        [, $product] = $this->companyAndProduct();
        $user = User::factory()->create()->assignRole('Customer');

        try {
            app(StartCreativeSearch::class)->handle($product, $user, ['search_type' => 'page', 'term' => 'Escola Concorrente', 'country' => 'BR']);
            $this->fail('A page search without a page id was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('term', $exception->errors());
        }

        $this->assertSame(0, AutomationTask::withoutGlobalScopes()->count());
    }
}
