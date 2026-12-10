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
}
