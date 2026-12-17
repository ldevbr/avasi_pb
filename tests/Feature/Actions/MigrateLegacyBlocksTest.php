<?php

namespace Tests\Feature\Actions;

use App\Actions\AddBlock;
use App\Actions\MigrateLegacyBlocks;
use App\Actions\RestoreLegacyBlocks;
use App\Enums\ComponentReviewStatus;
use App\Models\ComponentReview;
use App\Models\PageVersion;
use App\Models\SavedBlock;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Mockery;
use RuntimeException;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class MigrateLegacyBlocksTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /**
     * @return array<string, mixed>
     */
    private function faqBlock(string $id = 'f1'): array
    {
        return ['id' => $id, 'component' => 'faq.accordion', 'data' => ['title' => 'Dúvidas', 'items' => [['question' => 'Q1', 'answer' => 'A1']]]];
    }

    public function test_migrates_every_version_status_and_saved_blocks_and_touches_updated_at(): void
    {
        $this->travelTo(now()->subDay());
        $page = $this->pageWith(draft: [$this->faqBlock()], published: [$this->faqBlock()]);
        $variant = $this->variantOf($page);
        PageVersion::factory()->for($variant, 'variant')->archived()->withBlocks([$this->faqBlock()])->create();
        PageVersion::factory()->for($variant, 'variant')->withBlocks([$this->faqBlock()])->create(['status' => 'scheduled', 'scheduled_for' => now()->addWeek()]);
        $saved = SavedBlock::query()->create(['name' => 'Chamada', 'component' => 'cta.banner', 'block' => ['id' => 's1', 'component' => 'cta.banner', 'data' => ['title' => 'Vamos?', 'text' => 'Agora']]]);
        $this->travelBack();

        $result = app(MigrateLegacyBlocks::class)->handle();

        $this->assertSame(4, $result['versions']);
        $this->assertSame(1, $result['saved']);
        $versions = PageVersion::withoutGlobalScope(PageVersion::ACCOUNT_SCOPE)->get();
        $this->assertCount(4, $versions);

        foreach ($versions as $version) {
            $this->assertSame('faq.accordion-list', $version->blocks[0]['component']);
            $this->assertEquals([['question' => 'Q1', 'answer' => 'A1']], $version->blocks[0]['data']['questions']);
            $this->assertTrue($version->updated_at->isToday());
        }

        $saved = SavedBlock::withoutGlobalScope(SavedBlock::ACCOUNT_SCOPE)->find($saved->id);
        $this->assertSame('cta.band', $saved->component);
        $this->assertSame('cta.band', $saved->block['component']);
        $this->assertSame('Agora', $saved->block['data']['subtitle']);
        $this->assertSame(['target' => 'faq.accordion-list', 'count' => 4], $result['keys']['faq.accordion']);
    }

    public function test_writes_a_backup_and_restore_brings_blocks_and_reviews_back(): void
    {
        $original = ['id' => 'h1', 'component' => 'hero.kit-01', 'data' => ['title' => 'Antigo', 'extra_text' => 'Sobra']];
        $page = $this->pageWith(draft: [$original]);
        ComponentReview::query()->create(['component' => 'hero.kit-01', 'status' => ComponentReviewStatus::Approved, 'reviewed_at' => now()]);

        $result = app(MigrateLegacyBlocks::class)->handle();

        $this->assertNotNull($result['backup']);
        Storage::disk('local')->assertExists($result['backup']);
        $this->assertSame(1, $result['reviews']);
        $this->assertSame(['extra_text' => 1], $result['dropped']);
        $this->assertDatabaseMissing('component_reviews', ['component' => 'hero.kit-01']);

        $restored = app(RestoreLegacyBlocks::class)->handle();

        $this->assertSame(['versions' => 1, 'saved' => 0, 'reviews' => 1], $restored);
        $this->assertEquals([$original], $this->variantOf($page)->draftVersion->blocks);
        $this->assertSame(ComponentReviewStatus::Approved, ComponentReview::query()->where('component', 'hero.kit-01')->sole()->status);
    }

    public function test_removes_reviews_of_keys_outside_the_new_catalog_only(): void
    {
        ComponentReview::query()->create(['component' => 'hero.kit-01', 'status' => ComponentReviewStatus::Approved]);
        ComponentReview::query()->create(['component' => 'hero.center', 'status' => ComponentReviewStatus::Approved]);

        $result = app(MigrateLegacyBlocks::class)->handle();

        $this->assertSame(1, $result['reviews']);
        $this->assertSame(['hero.center'], ComponentReview::query()->pluck('component')->all());
    }

    public function test_second_run_changes_nothing_and_writes_no_backup(): void
    {
        $this->pageWith(draft: [$this->faqBlock()]);
        app(MigrateLegacyBlocks::class)->handle();

        $second = app(MigrateLegacyBlocks::class)->handle();

        $this->assertSame([0, 0, 0, null], [$second['versions'], $second['saved'], $second['reviews'], $second['backup']]);
        $this->assertCount(1, Storage::disk('local')->files('block-migrations'));
    }

    public function test_block_of_an_unknown_type_is_left_alone_and_reported(): void
    {
        $unknown = ['id' => 'c1', 'component' => 'countdown.kit-01', 'data' => ['title' => 'Faltam']];
        $page = $this->pageWith(draft: [$unknown, $this->faqBlock()]);

        $result = app(MigrateLegacyBlocks::class)->handle();

        $blocks = $this->variantOf($page)->draftVersion->blocks;
        $this->assertEquals($unknown, $blocks[0]);
        $this->assertSame('faq.accordion-list', $blocks[1]['component']);
        $this->assertSame(['target' => null, 'count' => 1], $result['keys']['countdown.kit-01']);
    }

    public function test_migrated_saved_block_can_be_added_in_the_editor(): void
    {
        $page = $this->pageWith(draft: []);
        $saved = SavedBlock::query()->create(['name' => 'FAQ', 'component' => 'faq.accordion', 'block' => $this->faqBlock('s1')]);
        app(MigrateLegacyBlocks::class)->handle();

        $block = app(AddBlock::class)->handle($this->variantOf($page), 'ignored', saved: SavedBlock::query()->find($saved->id));

        $this->assertSame('faq.accordion-list', $block['component']);
        $this->assertSame($block, BlockData::validate(app(ComponentRegistry::class)->get('faq.accordion-list'), $block, $page->site));
    }

    public function test_migration_stops_when_the_backup_cannot_be_written(): void
    {
        $page = $this->pageWith(draft: [$this->faqBlock()]);
        $disk = Mockery::mock(Filesystem::class);
        $disk->shouldReceive('put')->andReturnFalse();
        Storage::shouldReceive('disk')->with('local')->andReturn($disk);

        try {
            app(MigrateLegacyBlocks::class)->handle();
            $this->fail('The migration ran without a backup.');
        } catch (RuntimeException) {
            $this->assertSame('faq.accordion', $this->variantOf($page)->draftVersion->blocks[0]['component']);
        }
    }
}
