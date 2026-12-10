<?php

namespace Tests\Feature\Actions;

use App\Actions\CreateMenu;
use App\Actions\SaveMenuItems;
use App\Models\Page;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SaveMenuItemsTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function site(): Site
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);

        return $site;
    }

    public function test_replaces_the_items_with_the_given_tree_in_order(): void
    {
        $site = $this->site();
        $page = Page::factory()->for($site)->create(['path' => '/basico']);
        $menu = app(CreateMenu::class)->handle($site, 'Menu principal');

        app(SaveMenuItems::class)->handle($menu, [
            ['label' => 'Cursos', 'link_type' => 'none', 'children' => [
                ['label' => 'Inglês básico', 'link_type' => 'page', 'page_id' => $page->id],
            ]],
            ['label' => 'Depoimentos', 'link_type' => 'anchor', 'anchor' => '#depoimentos'],
            ['label' => 'Matricule-se', 'link_type' => 'url', 'url' => 'https://exemplo.com', 'style' => 'button', 'show_mobile' => false],
        ]);

        $items = $menu->rootItems()->get();
        $this->assertSame(['Cursos', 'Depoimentos', 'Matricule-se'], $items->pluck('label')->all());
        $this->assertSame($page->id, $items[0]->children->sole()->page_id);
        $this->assertSame('depoimentos', $items[1]->anchor);
        $this->assertSame('button', $items[2]->style);
        $this->assertFalse($items[2]->show_mobile);
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidItems(): array
    {
        return [
            'javascript url' => [['label' => 'X', 'link_type' => 'url', 'url' => 'javascript:alert(1)'], 'items.0.url'],
            'empty label' => [['label' => ' ', 'link_type' => 'none'], 'items.0.label'],
            'third level' => [['label' => 'A', 'link_type' => 'none', 'children' => [['label' => 'B', 'link_type' => 'none', 'children' => [['label' => 'C', 'link_type' => 'none']]]]], 'items.0.children.0.children'],
        ];
    }

    #[DataProvider('invalidItems')]
    public function test_rejects_invalid_items(array $item, string $errorKey): void
    {
        $menu = app(CreateMenu::class)->handle($this->site(), 'Menu');

        try {
            app(SaveMenuItems::class)->handle($menu, [$item]);
            $this->fail('The item should have been rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($errorKey, $exception->errors());
            $this->assertSame(0, $menu->items()->count());
        }
    }

    public function test_rejects_a_page_of_another_site(): void
    {
        $menu = app(CreateMenu::class)->handle($this->site(), 'Menu');
        $foreign = Page::factory()->create();

        $this->expectException(ValidationException::class);

        app(SaveMenuItems::class)->handle($menu, [['label' => 'Outra', 'link_type' => 'page', 'page_id' => $foreign->id]]);
    }
}
