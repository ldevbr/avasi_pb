<?php

namespace App\PageBuilder;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\HtmlString;

/**
 * Visual tokens of a site: 8 colors, fonts, size scale, corner radius and
 * button style. Published pages read them only through the CSS variables of
 * `cssVariables()`, so changing the theme restyles every page at once.
 * Unknown or invalid values fall back to the defaults.
 */
final readonly class Theme
{
    /**
     * Color tokens in display order, with their default hex value.
     *
     * @var array<string, string>
     */
    public const array DEFAULT_COLORS = [
        'primary' => '#4F46E5',
        'on-primary' => '#FFFFFF',
        'secondary' => '#0EA5E9',
        'bg' => '#FFFFFF',
        'surface' => '#F8FAFC',
        'text' => '#0F172A',
        'muted' => '#475569',
        'border' => '#E2E8F0',
    ];

    /**
     * Fonts offered to customers, self-hosted at build time (see
     * vite.config.js). Keys are the font aliases of `Vite::fonts()`.
     *
     * @var array<string, array{family: string|null, fallback: string}>
     */
    public const array FONTS = [
        'system' => ['family' => null, 'fallback' => 'ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif'],
        'inter' => ['family' => 'Inter', 'fallback' => 'ui-sans-serif, system-ui, sans-serif'],
        'poppins' => ['family' => 'Poppins', 'fallback' => 'ui-sans-serif, system-ui, sans-serif'],
        'montserrat' => ['family' => 'Montserrat', 'fallback' => 'ui-sans-serif, system-ui, sans-serif'],
        'dm-sans' => ['family' => 'DM Sans', 'fallback' => 'ui-sans-serif, system-ui, sans-serif'],
        'lato' => ['family' => 'Lato', 'fallback' => 'ui-sans-serif, system-ui, sans-serif'],
        'open-sans' => ['family' => 'Open Sans', 'fallback' => 'ui-sans-serif, system-ui, sans-serif'],
        'playfair-display' => ['family' => 'Playfair Display', 'fallback' => 'ui-serif, Georgia, serif'],
        'merriweather' => ['family' => 'Merriweather', 'fallback' => 'ui-serif, Georgia, serif'],
    ];

    /**
     * Root font size per scale; every rem-based size follows it.
     *
     * @var array<string, string>
     */
    public const array SCALES = ['compact' => '15px', 'normal' => '16px', 'wide' => '17px'];

    /**
     * @var array<string, string>
     */
    public const array RADII = ['square' => '0px', 'soft' => '6px', 'rounded' => '12px', 'pill' => '9999px'];

    /**
     * @var list<string>
     */
    public const array BUTTON_STYLES = ['solid', 'outline', 'shadow'];

    /**
     * @param  array<string, string>  $colors
     */
    private function __construct(
        public array $colors,
        public string $headingFont,
        public string $bodyFont,
        public string $scale,
        public string $radius,
        public string $buttons,
    ) {}

    public static function defaults(): self
    {
        return self::fromArray([]);
    }

    /**
     * Grays and one generic blue accent: the theme of the store screenshots,
     * so every thumbnail looks the same whatever the original colors were.
     */
    public static function neutral(): self
    {
        return self::fromArray([
            'colors' => [
                'primary' => '#2563EB',
                'on-primary' => '#FFFFFF',
                'secondary' => '#71717A',
                'bg' => '#FFFFFF',
                'surface' => '#F4F4F5',
                'text' => '#18181B',
                'muted' => '#52525B',
                'border' => '#E4E4E7',
            ],
        ]);
    }

    /**
     * Theme from stored tokens; anything missing or invalid uses the default.
     *
     * @param  array<string, mixed>|null  $tokens
     */
    public static function fromArray(?array $tokens): self
    {
        $tokens ??= [];
        $colors = [];

        foreach (self::DEFAULT_COLORS as $token => $default) {
            $colors[$token] = self::normalizeHex($tokens['colors'][$token] ?? null) ?? $default;
        }

        return new self(
            colors: $colors,
            headingFont: self::pick($tokens['heading_font'] ?? null, array_keys(self::FONTS), 'inter'),
            bodyFont: self::pick($tokens['body_font'] ?? null, array_keys(self::FONTS), 'inter'),
            scale: self::pick($tokens['scale'] ?? null, array_keys(self::SCALES), 'normal'),
            radius: self::pick($tokens['radius'] ?? null, array_keys(self::RADII), 'rounded'),
            buttons: self::pick($tokens['buttons'] ?? null, self::BUTTON_STYLES, 'solid'),
        );
    }

    /**
     * Translation keys of the problems in `$tokens`, by field path, for
     * strict validation before saving.
     *
     * @param  array<string, mixed>  $tokens
     * @return array<string, string>
     */
    public static function validationErrors(array $tokens): array
    {
        $errors = [];

        foreach (array_keys(self::DEFAULT_COLORS) as $token) {
            if (self::normalizeHex($tokens['colors'][$token] ?? null) === null) {
                $errors["colors.{$token}"] = 'themes.validation.color';
            }
        }

        $choices = [
            'heading_font' => array_keys(self::FONTS),
            'body_font' => array_keys(self::FONTS),
            'scale' => array_keys(self::SCALES),
            'radius' => array_keys(self::RADII),
            'buttons' => self::BUTTON_STYLES,
        ];

        foreach ($choices as $field => $allowed) {
            if (! in_array($tokens[$field] ?? null, $allowed, true)) {
                $errors[$field] = 'themes.validation.choice';
            }
        }

        return $errors;
    }

    /**
     * `#RGB` or `#RRGGBB` (any case) as uppercase `#RRGGBB`, or null.
     */
    public static function normalizeHex(mixed $value): ?string
    {
        if (! is_string($value) || preg_match('/^#?([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', trim($value), $matches) !== 1) {
            return null;
        }

        $hex = $matches[1];

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        return '#'.strtoupper($hex);
    }

    /**
     * `#4F46E5` as the space separated channels `79 70 229`.
     */
    public static function channels(string $hex): string
    {
        return implode(' ', array_map('hexdec', str_split(ltrim($hex, '#'), 2)));
    }

    /**
     * @return array{colors: array<string, string>, heading_font: string, body_font: string, scale: string, radius: string, buttons: string}
     */
    public function toArray(): array
    {
        return [
            'colors' => $this->colors,
            'heading_font' => $this->headingFont,
            'body_font' => $this->bodyFont,
            'scale' => $this->scale,
            'radius' => $this->radius,
            'buttons' => $this->buttons,
        ];
    }

    /**
     * The only CSS that changes per site. Every value comes from a validated
     * token, so it is safe inside a style tag.
     */
    public function cssVariables(): string
    {
        $lines = [];

        foreach ($this->colors as $token => $hex) {
            $lines[] = "  --c-{$token}: ".self::channels($hex).';';
        }

        $lines[] = '  --pb-radius: '.self::RADII[$this->radius].';';
        $lines[] = '  --pb-root-size: '.self::SCALES[$this->scale].';';
        $lines[] = '  --pb-font-heading: '.self::fontStack($this->headingFont).';';
        $lines[] = '  --pb-font-body: '.self::fontStack($this->bodyFont).';';

        return ":root {\n".implode("\n", $lines)."\n}";
    }

    /**
     * The same variables as `cssVariables()`, for a `style` attribute (theme
     * previews inside the panel).
     */
    public function inlineVariables(): string
    {
        $lines = array_map('trim', array_slice(explode("\n", $this->cssVariables()), 1, -1));

        return implode(' ', $lines);
    }

    /**
     * Self-hosted font faces and preloads for the theme fonts.
     */
    public function fontTags(): HtmlString
    {
        $aliases = array_values(array_unique(array_filter(
            [$this->headingFont, $this->bodyFont],
            fn (string $font): bool => self::FONTS[$font]['family'] !== null,
        )));

        if ($aliases === []) {
            return new HtmlString('');
        }

        return rescue(fn (): HtmlString => Vite::fonts($aliases), new HtmlString(''));
    }

    public static function fontStack(string $font): string
    {
        $definition = self::FONTS[$font] ?? self::FONTS['system'];

        return $definition['family'] === null
            ? $definition['fallback']
            : '"'.$definition['family'].'", '.$definition['fallback'];
    }

    /**
     * @param  list<string>  $allowed
     */
    private static function pick(mixed $value, array $allowed, string $default): string
    {
        return is_string($value) && in_array($value, $allowed, true) ? $value : $default;
    }
}
