<?php

namespace Tests\Feature\PageBuilder;

use App\Enums\PageDeliveryMode;
use App\Enums\PageVariantStatus;
use App\Models\Page;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\PageBuilder\VariantChooser;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class VariantChooserTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    /**
     * Page with published variants A (60%) and B (40%).
     */
    private function abPage(PageDeliveryMode $mode = PageDeliveryMode::Ab): array
    {
        $page = $this->pageWith(draft: null, published: [], attributes: ['delivery_mode' => $mode]);
        $a = $this->variantOf($page);
        $a->update(['weight' => 60]);
        $b = PageVariant::factory()->for($page)->create(['key' => 'B', 'weight' => 40]);
        PageVersion::factory()->for($b, 'variant')->published()->create();

        return [$page->refresh(), $a, $b];
    }

    private function choose(Page $page, array $context = [], ?int $sticky = null, int $ticket = 1): ?PageVariant
    {
        return app(VariantChooser::class)->choose($page, $context + ['device' => 'desktop'], $sticky, fn (int $min, int $max): int => $ticket)['variant'];
    }

    public function test_single_mode_always_serves_variant_a(): void
    {
        [$page, $a] = $this->abPage(PageDeliveryMode::Single);

        $this->assertTrue($a->is($this->choose($page, ticket: 100)));
    }

    public function test_ab_draws_by_weight(): void
    {
        [$page, $a, $b] = $this->abPage();

        $this->assertTrue($a->is($this->choose($page, ticket: 60)));
        $this->assertTrue($b->is($this->choose($page, ticket: 61)));
    }

    public function test_visitor_keeps_the_sticky_variant_while_it_can_be_served(): void
    {
        [$page, $a, $b] = $this->abPage();

        $this->assertTrue($b->is($this->choose($page, sticky: $b->id, ticket: 1)));

        $b->update(['status' => PageVariantStatus::Paused]);
        $this->assertTrue($a->is($this->choose($page, sticky: $b->id, ticket: 1)));
    }

    public function test_first_matching_rule_decides_before_the_ab(): void
    {
        [$page, $a, $b] = $this->abPage(PageDeliveryMode::RulesAb);
        $b->update(['status' => PageVariantStatus::RuleOnly, 'weight' => 0]);
        $a->update(['weight' => 100]);
        $page->update(['delivery_rules' => [
            ['id' => 'r1', 'match' => 'all', 'variant_id' => $b->id, 'conditions' => [
                ['source' => 'device', 'operator' => 'equals', 'value' => 'mobile'],
                ['source' => 'utm_campaign', 'operator' => 'contains', 'value' => 'bf'],
            ]],
        ]]);

        $this->assertTrue($b->is($this->choose($page->refresh(), ['device' => 'mobile', 'utm_campaign' => 'BF-2026'], sticky: $a->id)));
        $this->assertTrue($a->is($this->choose($page, ['device' => 'desktop', 'utm_campaign' => 'bf-2026'], sticky: $b->id)));
    }

    public function test_variants_without_a_published_version_are_never_served(): void
    {
        [$page, $a, $b] = $this->abPage();
        $b->versions()->delete();

        $this->assertTrue($a->is($this->choose($page, ticket: 100)));
    }
}
