<?php

namespace Tests\Feature\Actions;

use App\Actions\SaveDelivery;
use App\Enums\PageDeliveryMode;
use App\Models\PageVariant;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class SaveDeliveryTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_saves_mode_sticky_days_and_rules(): void
    {
        $page = $this->pageWith();
        $this->variantOf($page)->update(['weight' => 100]);
        $b = PageVariant::factory()->for($page)->create(['key' => 'B', 'weight' => 0]);

        app(SaveDelivery::class)->handle($page, PageDeliveryMode::RulesAb, 30, [
            ['match' => 'all', 'variant_id' => $b->id, 'conditions' => [['source' => 'utm_source', 'operator' => 'equals', 'value' => 'meta']]],
        ]);

        $page->refresh();
        $this->assertSame(PageDeliveryMode::RulesAb, $page->delivery_mode);
        $this->assertSame(30, $page->sticky_days);
        $this->assertSame($b->id, $page->delivery_rules[0]['variant_id']);
    }

    public function test_ab_needs_active_weights_adding_up_to_100(): void
    {
        $page = $this->pageWith();
        $this->variantOf($page)->update(['weight' => 50]);
        PageVariant::factory()->for($page)->create(['key' => 'B', 'weight' => 30]);

        try {
            app(SaveDelivery::class)->handle($page, PageDeliveryMode::Ab, 30, []);
            $this->fail('Weights adding up to 80% should be refused.');
        } catch (ValidationException $exception) {
            $this->assertSame([__('variants.validation.total', ['total' => 80])], $exception->errors()['weights']);
        }
    }

    public function test_rule_must_point_to_a_variant_of_the_same_page(): void
    {
        $page = $this->pageWith();
        $foreign = PageVariant::factory()->create();

        $this->expectException(ValidationException::class);

        app(SaveDelivery::class)->handle($page, PageDeliveryMode::Single, 30, [
            ['match' => 'all', 'variant_id' => $foreign->id, 'conditions' => [['source' => 'device', 'operator' => 'equals', 'value' => 'mobile']]],
        ]);
    }
}
