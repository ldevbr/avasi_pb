<?php

namespace Tests\Unit\PageBuilder;

use App\PageBuilder\Theme;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ThemeTest extends TestCase
{
    public function test_invalid_or_missing_tokens_fall_back_to_the_defaults(): void
    {
        $theme = Theme::fromArray([
            'colors' => ['primary' => '#16a34a', 'bg' => 'red', 'text' => '#12'],
            'heading_font' => 'comic-sans',
            'radius' => 'pill',
        ]);

        $this->assertSame('#16A34A', $theme->colors['primary']);
        $this->assertSame('#FFFFFF', $theme->colors['bg']);
        $this->assertSame('#0F172A', $theme->colors['text']);
        $this->assertSame('inter', $theme->headingFont);
        $this->assertSame('pill', $theme->radius);
    }

    public function test_css_variables_hold_rgb_channels_radius_scale_and_fonts(): void
    {
        $css = Theme::fromArray(['colors' => ['primary' => '#4F46E5'], 'heading_font' => 'poppins', 'scale' => 'wide', 'radius' => 'square'])->cssVariables();

        $this->assertStringStartsWith(':root {', $css);
        $this->assertStringContainsString('--c-primary: 79 70 229;', $css);
        $this->assertStringContainsString('--c-on-primary: 255 255 255;', $css);
        $this->assertStringContainsString('--pb-radius: 0px;', $css);
        $this->assertStringContainsString('--pb-root-size: 17px;', $css);
        $this->assertStringContainsString('--pb-font-heading: "Poppins", ui-sans-serif', $css);
    }

    /**
     * @return array<string, array{mixed, string|null}>
     */
    public static function hexValues(): array
    {
        return [
            'six digits lowercase' => ['#16a34a', '#16A34A'],
            'without hash' => ['16a34a', '#16A34A'],
            'three digits' => ['#fff', '#FFFFFF'],
            'css injection' => ['#fff; } body { display:none', null],
            'name' => ['red', null],
            'not a string' => [123, null],
        ];
    }

    #[DataProvider('hexValues')]
    public function test_normalizes_hex_colors(mixed $value, ?string $expected): void
    {
        $this->assertSame($expected, Theme::normalizeHex($value));
    }

    public function test_strict_validation_reports_each_invalid_token(): void
    {
        $tokens = Theme::defaults()->toArray();
        $tokens['colors']['muted'] = 'blue';
        $tokens['buttons'] = 'glow';

        $this->assertSame(
            ['colors.muted' => 'themes.validation.color', 'buttons' => 'themes.validation.choice'],
            Theme::validationErrors($tokens),
        );
        $this->assertSame([], Theme::validationErrors(Theme::defaults()->toArray()));
    }
}
