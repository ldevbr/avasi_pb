<?php

namespace Tests\Feature\PageBuilder;

use App\Models\Site;
use App\PageBuilder\RenderContext;
use Tests\TestCase;

class ButtonComponentTest extends TestCase
{
    private const string TEMPLATE = '<x-pb::button :pb="$pb" :button="$button" class="pb-btn px-6"><x-slot:before><svg class="icon-before"></svg></x-slot:before><x-slot:after><svg class="icon-after"></svg></x-slot:after></x-pb::button>';

    public function test_renders_the_link_with_the_icons_around_the_text(): void
    {
        $view = $this->blade(self::TEMPLATE, [
            'pb' => new RenderContext(new Site),
            'button' => ['text' => 'Quero começar', 'link' => ['type' => 'url', 'target' => 'https://example.com', 'new_tab' => true]],
        ]);

        $view->assertSeeInOrder(['href="https://example.com"', 'class="pb-btn px-6"', 'target="_blank"', 'icon-before', 'Quero começar', 'icon-after'], false);
    }

    public function test_unsafe_links_point_nowhere_and_text_is_escaped(): void
    {
        $view = $this->blade(self::TEMPLATE, [
            'pb' => new RenderContext(new Site),
            'button' => ['text' => '<b>Oi</b>', 'link' => ['type' => 'url', 'target' => 'javascript:alert(1)']],
        ]);

        $view->assertSee('href="#"', false);
        $view->assertSee('&lt;b&gt;Oi&lt;/b&gt;', false);
        $view->assertDontSee('javascript:', false);
    }

    public function test_button_without_text_renders_nothing(): void
    {
        $view = $this->blade(self::TEMPLATE, ['pb' => new RenderContext(new Site), 'button' => ['text' => null, 'link' => null]]);

        $this->assertSame('', trim((string) $view));
    }
}
