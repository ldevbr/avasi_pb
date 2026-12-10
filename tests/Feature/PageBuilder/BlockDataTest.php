<?php

namespace Tests\Feature\PageBuilder;

use App\Models\Page;
use App\Models\Site;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BlockDataTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function hero(): array
    {
        return BlockData::create(app(ComponentRegistry::class)->get('hero.image-right'));
    }

    private function site(): Site
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);

        return $site;
    }

    /**
     * Error messages of validating `$block` as a hero on `$site`.
     *
     * @return array<string, list<string>>
     */
    private function errors(array $block, Site $site): array
    {
        try {
            BlockData::validate(app(ComponentRegistry::class)->get('hero.image-right'), $block, $site);

            return [];
        } catch (ValidationException $exception) {
            return $exception->errors();
        }
    }

    public function test_normalizing_drops_unknown_keys_and_invalid_colors(): void
    {
        $block = $this->hero();
        $block['data']['onclick'] = 'alert(1)';
        $block['malicious'] = true;
        $block['colors'] = ['background' => ['hex' => 'url(javascript:alert(1))'], 'heading' => ['token' => 'primary'], 'unknown' => ['hex' => '#000000']];

        $normalized = BlockData::normalize(app(ComponentRegistry::class)->get('hero.image-right'), $block);

        $this->assertArrayNotHasKey('onclick', $normalized['data']);
        $this->assertArrayNotHasKey('malicious', $normalized);
        $this->assertSame(['heading' => ['token' => 'primary']], $normalized['colors']);
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function linkUrls(): array
    {
        return [
            'https' => ['https://exemplo.com/oferta', true],
            'whatsapp' => ['https://wa.me/5511999999999', true],
            'mailto' => ['mailto:contato@exemplo.com', true],
            'tel' => ['tel:+5511999999999', true],
            'relative path' => ['/obrigado', true],
            'javascript' => ['javascript:alert(1)', false],
            'data' => ['data:text/html,<script>alert(1)</script>', false],
            'protocol relative' => ['//evil.example', false],
        ];
    }

    #[DataProvider('linkUrls')]
    public function test_only_safe_urls_are_accepted_in_links(string $url, bool $accepted): void
    {
        $block = $this->hero();
        $block['data']['button']['link'] = ['type' => 'url', 'target' => $url];

        $errors = $this->errors($block, $this->site());

        $this->assertSame($accepted, ! isset($errors['data.button.link.target']));
    }

    public function test_page_links_must_point_to_a_page_of_the_same_site(): void
    {
        $site = $this->site();
        $own = Page::factory()->for($site)->create();
        $foreign = Page::factory()->create();
        $block = $this->hero();

        $block['data']['button']['link'] = ['type' => 'page', 'target' => $own->id];
        $this->assertSame([], $this->errors($block, $site));

        $block['data']['button']['link'] = ['type' => 'page', 'target' => $foreign->id];
        $this->assertSame([__('components.validation.link')], $this->errors($block, $site)['data.button.link.target']);
    }

    public function test_images_must_belong_to_a_site_of_the_same_account(): void
    {
        $site = $this->site();
        $sibling = Site::factory()->for($site->account)->create();
        $foreign = Site::factory()->create();
        $block = $this->hero();

        $block['data']['image']['path'] = "sites/{$sibling->id}/images/foto.webp";
        $this->assertSame([], $this->errors($block, $site));

        foreach (["sites/{$foreign->id}/images/foto.webp", "sites/{$site->id}/images/../../segredo.pdf", 'outro/lugar.png'] as $path) {
            $block['data']['image']['path'] = $path;
            $this->assertSame([__('components.validation.image')], $this->errors($block, $site)['data.image.path'], $path);
        }
    }

    public function test_required_fields_and_lengths_follow_the_schema(): void
    {
        $block = $this->hero();
        $block['data']['title'] = '';
        $block['data']['badge'] = str_repeat('a', 41);

        $errors = $this->errors($block, $this->site());

        $this->assertArrayHasKey('data.title', $errors);
        $this->assertArrayHasKey('data.badge', $errors);
    }
}
