<?php

namespace Tests\Feature\Actions;

use App\Actions\UpdateBlock;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class UpdateBlockTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_merges_content_elements_colors_and_appearance(): void
    {
        $hero = $this->makeBlock('hero.centered');
        $page = $this->pageWith(draft: [$hero]);

        app(UpdateBlock::class)->handle($this->variantOf($page), $hero['id'], [
            'data' => ['title' => 'Novo título'],
            'elements' => ['badge' => false],
            'colors' => ['button_bg' => ['hex' => '#16a34a']],
            'spacing' => 'sm',
            'visibility' => ['mobile' => false],
        ]);

        $block = $this->variantOf($page)->draftVersion->blocks[0];
        $this->assertSame('Novo título', $block['data']['title']);
        $this->assertSame($hero['data']['subtitle'], $block['data']['subtitle']);
        $this->assertFalse($block['elements']['badge']);
        $this->assertSame(['hex' => '#16A34A'], $block['colors']['button_bg']);
        $this->assertSame('sm', $block['spacing']);
        $this->assertEquals(['desktop' => true, 'mobile' => false], $block['visibility']);
    }

    public function test_resetting_a_color_slot_returns_to_the_theme_default(): void
    {
        $hero = $this->makeBlock('hero.centered', ['colors' => ['background' => ['hex' => '#000000']]]);
        $page = $this->pageWith(draft: [$hero]);

        app(UpdateBlock::class)->handle($this->variantOf($page), $hero['id'], ['colors' => ['background' => null]]);

        $this->assertSame([], $this->variantOf($page)->draftVersion->blocks[0]['colors']);
    }

    public function test_invalid_content_is_rejected_and_the_draft_is_unchanged(): void
    {
        $hero = $this->makeBlock('hero.centered');
        $page = $this->pageWith(draft: [$hero]);

        try {
            app(UpdateBlock::class)->handle($this->variantOf($page), $hero['id'], ['data' => ['button' => ['text' => 'Ir', 'link' => ['type' => 'url', 'target' => 'javascript:alert(1)']]]]);
            $this->fail('An unsafe link should have been rejected.');
        } catch (ValidationException) {
            $this->assertEquals($hero, $this->variantOf($page)->draftVersion->blocks[0]);
        }
    }
}
