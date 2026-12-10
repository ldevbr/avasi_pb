<?php

namespace Tests\Feature\Actions;

use App\Actions\SaveBlockToLibrary;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class SaveBlockToLibraryTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_saves_the_configured_block_in_the_account(): void
    {
        $hero = $this->makeBlock('hero.centered', ['data' => ['title' => 'Hero da Black Friday']]);
        $page = $this->pageWith(draft: [$hero]);

        $saved = app(SaveBlockToLibrary::class)->handle($this->variantOf($page), $hero['id'], '  Hero BF  ');

        $this->assertSame('Hero BF', $saved->name);
        $this->assertSame('hero.centered', $saved->component);
        $this->assertSame('Hero da Black Friday', $saved->block['data']['title']);
        $this->assertSame($page->account_id, $saved->account_id);
    }
}
