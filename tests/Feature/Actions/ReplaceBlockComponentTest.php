<?php

namespace Tests\Feature\Actions;

use App\Actions\ReplaceBlockComponent;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class ReplaceBlockComponentTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_switching_layout_keeps_the_shared_content_and_settings(): void
    {
        $hero = $this->makeBlock('hero.image-right', [
            'data' => ['title' => 'Meu título', 'subtitle' => 'Meu subtítulo'],
            'elements' => ['badge' => false],
            'colors' => ['button_bg' => ['hex' => '#16A34A']],
            'spacing' => 'sm',
        ]);
        $page = $this->pageWith(draft: [$hero]);

        $block = app(ReplaceBlockComponent::class)->handle($this->variantOf($page), $hero['id'], 'hero.centered');

        $this->assertSame('hero.centered', $block['component']);
        $this->assertSame($hero['id'], $block['id']);
        $this->assertSame('Meu título', $block['data']['title']);
        $this->assertSame('Meu subtítulo', $block['data']['subtitle']);
        $this->assertFalse($block['elements']['badge']);
        $this->assertSame(['button_bg' => ['hex' => '#16A34A']], $block['colors']);
        $this->assertSame('sm', $block['spacing']);
        $this->assertArrayNotHasKey('image', $block['data']);
    }

    public function test_switching_layouts_of_the_same_type_keeps_every_field(): void
    {
        $hero = $this->makeBlock('hero.split-right', [
            'data' => ['title' => 'Título', 'image' => ['path' => 'sites/1/images/foto.jpg', 'alt' => 'Foto'], 'items' => [['text' => 'Um'], ['text' => 'Dois']]],
            'elements' => ['items' => true, 'image' => true],
        ]);
        $page = $this->pageWith(draft: [$hero]);

        $block = app(ReplaceBlockComponent::class)->handle($this->variantOf($page), $hero['id'], 'hero.center');
        $back = app(ReplaceBlockComponent::class)->handle($this->variantOf($page), $hero['id'], 'hero.split-left');

        $this->assertSame('hero.center', $block['component']);
        $this->assertSame($hero['data'], $block['data']);
        $this->assertSame($hero['data'], $back['data']);
        $this->assertTrue($back['elements']['items']);
        $this->assertTrue($back['elements']['image']);
    }
}
