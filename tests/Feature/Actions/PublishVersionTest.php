<?php

namespace Tests\Feature\Actions;

use App\Actions\PublishVersion;
use App\Enums\PageVersionStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use InvalidArgumentException;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class PublishVersionTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_draft_goes_live_and_the_previous_version_moves_to_the_history(): void
    {
        $page = $this->pageWith(
            draft: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Novo']])],
            published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Antigo']])],
        );
        $actor = User::factory()->create();

        $version = app(PublishVersion::class)->handle($this->variantOf($page), $actor, 'Nova headline');

        $variant = $this->variantOf($page);
        $this->assertSame(PageVersionStatus::Published, $version->status);
        $this->assertSame('Novo', $variant->publishedVersion->blocks[0]['data']['title']);
        $this->assertSame('Nova headline', $version->note);
        $this->assertSame($actor->id, $version->created_by);
        $this->assertNull($variant->draftVersion);
        $this->assertSame(['Antigo'], $variant->versions()->where('status', PageVersionStatus::Archived)->get()->map(fn ($v) => $v->blocks[0]['data']['title'])->all());
    }

    public function test_nothing_to_publish_without_a_draft(): void
    {
        $page = $this->pageWith(draft: null, published: []);

        $this->expectException(InvalidArgumentException::class);

        app(PublishVersion::class)->handle($this->variantOf($page));
    }
}
