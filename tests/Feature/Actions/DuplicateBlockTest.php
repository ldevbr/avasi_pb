<?php

namespace Tests\Feature\Actions;

use App\Actions\DuplicateBlock;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class DuplicateBlockTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_copies_the_block_right_below_with_a_new_id(): void
    {
        $hero = $this->makeBlock('hero.centered', ['data' => ['title' => 'Original']]);
        $page = $this->pageWith(draft: [$hero, $this->makeBlock('footer.simple')]);

        $copy = app(DuplicateBlock::class)->handle($this->variantOf($page), $hero['id']);

        $blocks = $this->variantOf($page)->draftVersion->blocks;
        $this->assertSame(['hero.centered', 'hero.centered', 'footer.simple'], array_column($blocks, 'component'));
        $this->assertSame($copy['id'], $blocks[1]['id']);
        $this->assertNotSame($hero['id'], $copy['id']);
        $this->assertSame('Original', $blocks[1]['data']['title']);
    }
}
