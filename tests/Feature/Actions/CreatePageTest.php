<?php

namespace Tests\Feature\Actions;

use App\Actions\CreatePage;
use App\Enums\PageVersionStatus;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class CreatePageTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    private function site(): Site
    {
        $site = Site::factory()->create(['name' => 'Loja da Ana']);
        app(CurrentAccount::class)->set($site->account);

        return $site;
    }

    public function test_first_page_becomes_home_with_variant_a_and_a_branded_starter_draft(): void
    {
        $site = $this->site();

        $page = app(CreatePage::class)->handle($site, 'Início', 'Página inicial');

        $this->assertSame('/inicio', $page->path);
        $this->assertTrue($page->is_home);
        $variant = $this->variantOf($page);
        $this->assertSame('A', $variant->key);
        $draft = $variant->versions()->sole();
        $this->assertSame(PageVersionStatus::Draft, $draft->status);
        $this->assertSame(['navigation.simple', 'footer.simple'], array_column($draft->blocks, 'component'));
        $this->assertSame('Loja da Ana', $draft->blocks[0]['data']['brand']);
    }

    public function test_later_pages_are_not_home(): void
    {
        $site = $this->site();
        app(CreatePage::class)->handle($site, 'inicio', 'Início');

        $page = app(CreatePage::class)->handle($site, '/Oferta Especial/', 'Oferta');

        $this->assertSame('/oferta-especial', $page->path);
        $this->assertFalse($page->is_home);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function invalidPaths(): array
    {
        return [
            'empty' => ['  / ', 'pages.validation.path_invalid'],
            'reserved' => ['/build/app', 'pages.validation.path_reserved'],
            'taken' => ['oferta', 'pages.validation.path_taken'],
        ];
    }

    #[DataProvider('invalidPaths')]
    public function test_rejects_invalid_paths(string $path, string $messageKey): void
    {
        $site = $this->site();
        app(CreatePage::class)->handle($site, 'oferta', 'Oferta');

        try {
            app(CreatePage::class)->handle($site, $path, 'Outra');
            $this->fail('The path should have been rejected.');
        } catch (ValidationException $exception) {
            $this->assertSame([__($messageKey)], $exception->errors()['path']);
            $this->assertSame(1, $site->pages()->count());
        }
    }

    public function test_copies_the_current_content_of_a_source_page(): void
    {
        $source = $this->pageWith(draft: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Copiar']])]);

        $copy = app(CreatePage::class)->handle($source->site, 'copia', 'Cópia', $source);

        $this->assertSame('Copiar', $this->variantOf($copy)->draftVersion->blocks[0]['data']['title']);
    }
}
