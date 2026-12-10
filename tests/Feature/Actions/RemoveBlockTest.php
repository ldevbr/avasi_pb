<?php

namespace Tests\Feature\Actions;

use App\Actions\RemoveBlock;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use InvalidArgumentException;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class RemoveBlockTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_removes_the_block_from_the_draft(): void
    {
        $hero = $this->makeBlock('hero.centered');
        $page = $this->pageWith(draft: [$this->makeBlock('navigation.simple'), $hero]);

        app(RemoveBlock::class)->handle($this->variantOf($page), $hero['id']);

        $this->assertSame(['navigation.simple'], $this->draftComponents($page));
    }

    public function test_rejects_a_block_of_another_page(): void
    {
        $page = $this->pageWith(draft: [$this->makeBlock('navigation.simple')]);
        $otherBlock = $this->makeBlock('hero.centered');

        $this->expectException(InvalidArgumentException::class);

        app(RemoveBlock::class)->handle($this->variantOf($page), $otherBlock['id']);
    }
}
