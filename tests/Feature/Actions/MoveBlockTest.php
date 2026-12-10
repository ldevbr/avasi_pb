<?php

namespace Tests\Feature\Actions;

use App\Actions\MoveBlock;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class MoveBlockTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_moves_blocks_up_and_down_and_stops_at_the_edges(): void
    {
        $navigation = $this->makeBlock('navigation.simple');
        $hero = $this->makeBlock('hero.centered');
        $footer = $this->makeBlock('footer.simple');
        $page = $this->pageWith(draft: [$navigation, $hero, $footer]);
        $variant = $this->variantOf($page);

        app(MoveBlock::class)->handle($variant, $hero['id'], -1);
        $this->assertSame(['hero.centered', 'navigation.simple', 'footer.simple'], $this->draftComponents($page));

        app(MoveBlock::class)->handle($variant, $hero['id'], -1);
        $this->assertSame(['hero.centered', 'navigation.simple', 'footer.simple'], $this->draftComponents($page));

        app(MoveBlock::class)->handle($variant, $navigation['id'], 1);
        $this->assertSame(['hero.centered', 'footer.simple', 'navigation.simple'], $this->draftComponents($page));
    }
}
