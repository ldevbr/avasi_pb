<?php

namespace Tests\Feature\PageBuilder;

use App\Models\Site;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\LegacyBlockMapper;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LegacyBlockMapperTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function legacyBlock(string $component, array $data, array $overrides = []): array
    {
        return [
            'id' => 'b1',
            'component' => $component,
            'hidden' => false,
            'visibility' => ['desktop' => true, 'mobile' => false],
            'spacing' => 'sm',
            'anchor' => 'oferta',
            'elements' => [],
            'colors' => [],
            'data' => $data,
            ...$overrides,
        ];
    }

    public function test_successor_of_hand_made_keeps_content_with_renames(): void
    {
        $result = app(LegacyBlockMapper::class)->map($this->legacyBlock('faq.accordion', [
            'title' => 'Dúvidas',
            'subtitle' => 'Antes de comprar',
            'items' => [['question' => 'Q1', 'answer' => 'A1'], ['question' => 'Q2', 'answer' => 'A2']],
        ], ['elements' => ['subtitle' => true], 'colors' => ['accent' => ['hex' => '#16A34A']]]));
        $block = $result['block'];

        $this->assertSame('faq.accordion-list', $result['target']);
        $this->assertSame('faq.accordion-list', $block['component']);
        $this->assertSame(['b1', 'oferta', 'sm', ['desktop' => true, 'mobile' => false]], [$block['id'], $block['anchor'], $block['spacing'], $block['visibility']]);
        $this->assertSame('Dúvidas', $block['data']['title']);
        $this->assertSame([['question' => 'Q1', 'answer' => 'A1'], ['question' => 'Q2', 'answer' => 'A2']], $block['data']['questions']);
        $this->assertTrue($block['elements']['subtitle']);
        $this->assertSame(['accent' => ['hex' => '#16A34A']], $block['colors']);
        $this->assertSame([], $result['dropped']);
    }

    public function test_logo_names_become_the_alt_text_of_the_logos(): void
    {
        $result = app(LegacyBlockMapper::class)->map($this->legacyBlock('social-proof.logos', [
            'title' => 'Clientes',
            'logos' => [
                ['name' => 'Acme', 'image' => ['path' => 'sites/1/images/acme.png', 'alt' => null]],
                ['name' => 'Beta', 'image' => ['path' => null, 'alt' => 'Beta S/A']],
            ],
        ]));

        $this->assertSame('social-proof.logo-row', $result['target']);
        $this->assertSame([
            ['logo' => ['path' => 'sites/1/images/acme.png', 'alt' => 'Acme']],
            ['logo' => ['path' => null, 'alt' => 'Beta S/A']],
        ], $result['block']['data']['logos']);
    }

    public function test_text_of_the_banner_becomes_the_subtitle_with_its_element(): void
    {
        $result = app(LegacyBlockMapper::class)->map($this->legacyBlock('cta.banner', ['title' => 'Vamos?', 'text' => 'Últimas vagas'], ['elements' => ['text' => false]]));

        $this->assertSame('cta.band', $result['target']);
        $this->assertSame('Últimas vagas', $result['block']['data']['subtitle']);
        $this->assertFalse($result['block']['elements']['subtitle']);
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function generatedHeroes(): array
    {
        return [
            'background photo' => [['title' => 'T', 'background' => ['path' => 'sites/1/images/bg.jpg', 'alt' => null], 'image' => ['path' => 'sites/1/images/a.jpg', 'alt' => null]], 'hero.background'],
            'side photo' => [['title' => 'T', 'image' => ['path' => 'sites/1/images/a.jpg', 'alt' => null]], 'hero.split-right'],
            'text only' => [['title' => 'T', 'image' => ['path' => null, 'alt' => null]], 'hero.center'],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    #[DataProvider('generatedHeroes')]
    public function test_generated_hero_picks_its_layout_by_content(array $data, string $target): void
    {
        $this->assertSame($target, app(LegacyBlockMapper::class)->targetKey($this->legacyBlock('hero.kit-01', $data)));
    }

    public function test_generated_blocks_of_other_types_pick_their_layout(): void
    {
        $mapper = app(LegacyBlockMapper::class);

        $this->assertSame('social-proof.stats', $mapper->targetKey($this->legacyBlock('social-proof.kit-02', ['stats' => [['value' => '1', 'label' => 'x']]])));
        $this->assertSame('social-proof.logo-row', $mapper->targetKey($this->legacyBlock('social-proof.kit-03', ['logos' => [['logo' => null]]])));
        $this->assertSame('cta.split-image', $mapper->targetKey($this->legacyBlock('cta.kit-01', ['image' => ['path' => 'sites/1/images/a.jpg']])));
        $this->assertSame('footer.columns', $mapper->targetKey($this->legacyBlock('footer.kit-01', ['menu' => 1, 'menu_2' => 2])));
        $this->assertSame('pricing.cards', $mapper->targetKey($this->legacyBlock('pricing.kit-01', [])));
    }

    public function test_title_end_is_joined_into_the_title(): void
    {
        $result = app(LegacyBlockMapper::class)->map($this->legacyBlock('hero.kit-01', ['title' => 'Um título', 'title_highlight' => 'que mostra', 'title_end' => 'o valor']));

        $this->assertSame('Um título que mostra o valor', $result['block']['data']['title']);
        $this->assertNull($result['block']['data']['title_highlight']);
        $this->assertSame([], $result['dropped']);
    }

    public function test_values_that_do_not_fit_are_dropped_and_the_block_validates(): void
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);

        $result = app(LegacyBlockMapper::class)->map($this->legacyBlock('cta.kit-02', [
            'title' => Str::repeat('a', 300),
            'button' => 'texto solto',
            'items' => array_fill(0, 9, ['text' => 'Item', 'extra' => 'x']),
            'extra_text_2' => 'Sobra',
            'note' => '',
        ]));
        $block = $result['block'];

        $this->assertSame('cta.band', $result['target']);
        $this->assertSame(120, mb_strlen($block['data']['title']));
        $this->assertCount(6, $block['data']['items']);
        $this->assertSame('', $block['data']['note']);
        $this->assertEqualsCanonicalizing(['button', 'extra_text_2'], $result['dropped']);
        $this->assertSame($block, BlockData::validate(app(ComponentRegistry::class)->get('cta.band'), $block, $site));
    }

    public function test_blank_required_text_falls_back_to_the_default(): void
    {
        $result = app(LegacyBlockMapper::class)->map($this->legacyBlock('faq.kit-01', ['title' => '', 'questions' => [['question' => '', 'answer' => 'A'], ['question' => 'Q', 'answer' => 'A']]]));

        $this->assertSame(__('components.samples.faq_title'), $result['block']['data']['title']);
        $this->assertSame([['question' => 'Q', 'answer' => 'A']], $result['block']['data']['questions']);
    }

    public function test_unknown_type_has_no_target_and_a_layout_needs_no_migration(): void
    {
        $mapper = app(LegacyBlockMapper::class);

        $this->assertNull($mapper->targetKey($this->legacyBlock('countdown.kit-01', [])));
        $this->assertNull($mapper->targetKey($this->legacyBlock('weird', [])));
        $this->assertTrue($mapper->needsMigration($this->legacyBlock('hero.kit-01', [])));
        $this->assertFalse($mapper->needsMigration($this->legacyBlock('hero.center', [])));
    }

    public function test_cleared_optional_texts_stay_empty(): void
    {
        $result = app(LegacyBlockMapper::class)->map($this->legacyBlock('hero.centered', ['badge' => null, 'title' => 'T', 'subtitle' => null]));

        $this->assertNull($result['block']['data']['badge']);
        $this->assertNull($result['block']['data']['subtitle']);
        $this->assertSame([], $result['dropped']);
    }

    public function test_emptied_list_switches_its_element_off(): void
    {
        $result = app(LegacyBlockMapper::class)->map($this->legacyBlock('cta.kit-01', ['title' => 'T', 'items' => []], ['elements' => ['items' => true]]));

        $this->assertFalse($result['block']['elements']['items']);
    }
}
