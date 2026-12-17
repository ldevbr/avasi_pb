<?php

namespace App\Filament\Forms;

use App\Models\Page;
use App\Models\Site;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentDefinition;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\Theme;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;

/**
 * The editor's "Bloco" panel, generated from the component schema: content
 * fields, elements on/off, appearance and block colors. Also converts
 * between the block JSON and the form state (links keep one field per
 * destination type; colors keep a choice plus a hex).
 */
final class BlockForm
{
    /**
     * Image types accepted for blocks (no SVG: it can carry scripts).
     *
     * @var list<string>
     */
    private const array IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif'];

    /**
     * @param  list<array<string, mixed>>  $blocks  blocks of the page, for anchor links
     * @return list<Component>
     */
    public static function components(ComponentDefinition $component, Site $site, array $blocks, string $blockId, Closure $resetColors): array
    {
        $context = ['site' => $site, 'anchors' => self::anchorOptions($blocks, $blockId)];
        $elementOfField = [];

        $elements = array_filter($component->elements, fn (string $element): bool => $component->usesElement($element), ARRAY_FILTER_USE_KEY);

        foreach ($elements as $element => $definition) {
            foreach ($definition['fields'] as $field) {
                $elementOfField[$field] = $element;
            }
        }

        $fields = [];

        foreach ($component->fields as $name => $field) {
            if (! $component->usesField($name)) {
                continue;
            }

            $input = self::field($name, $field, $context);

            if (isset($elementOfField[$name])) {
                $element = $elementOfField[$name];
                $input->visible(fn (Get $get): bool => (bool) $get('../elements.'.$element));
            }

            $fields[] = $input;
        }

        $sections = [
            Section::make(fn (): string => __('editor.sections.content'))
                ->compact()
                ->schema([Group::make($fields)->statePath('data')]),
        ];

        if ($elements !== []) {
            $sections[] = Section::make(fn (): string => __('editor.sections.elements'))
                ->compact()
                ->schema([Group::make(array_map(
                    fn (string $element, array $definition): Checkbox => Checkbox::make($element)->label(fn (): string => __($definition['label']))->live(),
                    array_keys($elements),
                    $elements,
                ))->statePath('elements')]);
        }

        $sections[] = Section::make(fn (): string => __('editor.sections.appearance'))
            ->compact()
            ->schema([
                ToggleButtons::make('spacing')
                    ->label(fn (): string => __('editor.fields.spacing'))
                    ->options(fn (): array => collect(BlockData::SPACINGS)->mapWithKeys(fn (string $spacing): array => [$spacing => __("editor.spacing.{$spacing}")])->all())
                    ->inline()
                    ->grouped()
                    ->live(),
                TextInput::make('anchor')
                    ->label(fn (): string => __('editor.fields.anchor'))
                    ->helperText(fn (): string => __('editor.fields.anchor_helper'))
                    ->prefix('#')
                    ->maxLength(40)
                    ->live(onBlur: true),
                Grid::make(2)->statePath('visibility')->schema([
                    Checkbox::make('desktop')->label(fn (): string => __('editor.fields.desktop'))->live(),
                    Checkbox::make('mobile')->label(fn (): string => __('editor.fields.mobile'))->live(),
                ]),
            ]);

        if ($component->colors !== []) {
            $sections[] = Section::make(fn (): string => __('editor.sections.colors'))
                ->compact()
                ->headerActions([
                    Action::make('resetColors')
                        ->label(fn (): string => __('editor.actions.reset_colors'))
                        ->link()
                        ->action($resetColors),
                ])
                ->schema([Group::make(array_map(
                    fn (string $slot, string $token): Grid => self::colorField($slot, $token),
                    array_keys($component->colors),
                    $component->colors,
                ))->statePath('colors')]);
        }

        return $sections;
    }

    /**
     * Form state of a block.
     *
     * @param  array<string, mixed>  $block
     * @return array<string, mixed>
     */
    public static function toState(ComponentDefinition $component, array $block): array
    {
        $data = [];

        foreach ($component->fields as $name => $field) {
            $data[$name] = self::valueToState($field, $block['data'][$name] ?? null);
        }

        $colors = [];

        foreach ($component->colors as $slot => $token) {
            $color = $block['colors'][$slot] ?? null;
            $colors[$slot] = [
                'choice' => match (true) {
                    isset($color['token']) => 'token:'.$color['token'],
                    isset($color['hex']) => 'custom',
                    default => '',
                },
                'hex' => $color['hex'] ?? Theme::DEFAULT_COLORS[$color['token'] ?? $token],
            ];
        }

        return [
            'data' => $data,
            'elements' => $block['elements'],
            'spacing' => $block['spacing'],
            'anchor' => $block['anchor'] ?? null,
            'visibility' => $block['visibility'],
            'colors' => $colors,
        ];
    }

    /**
     * Block changes (for UpdateBlock) from the form state. Only the fields
     * in the state are sent (the layout shows them and their element is on;
     * hidden fields are not dehydrated): UpdateBlock merges them, so the
     * values of the others stay in the block.
     *
     * @param  array<string, mixed>  $state
     * @return array<string, mixed>
     */
    public static function fromState(ComponentDefinition $component, array $state): array
    {
        $data = [];

        foreach ($component->fields as $name => $field) {
            if ($component->usesField($name) && array_key_exists($name, (array) ($state['data'] ?? []))) {
                $data[$name] = self::stateToValue($field, $state['data'][$name]);
            }
        }

        $colors = [];

        foreach (array_keys($component->colors) as $slot) {
            $choice = (string) ($state['colors'][$slot]['choice'] ?? '');

            $colors[$slot] = match (true) {
                str_starts_with($choice, 'token:') => ['token' => substr($choice, 6)],
                $choice === 'custom' => ['hex' => $state['colors'][$slot]['hex'] ?? null],
                default => null,
            };
        }

        return [
            'data' => $data,
            'elements' => array_map(fn (mixed $value): bool => (bool) $value, (array) ($state['elements'] ?? [])),
            'spacing' => $state['spacing'] ?? null,
            'anchor' => $state['anchor'] ?? null,
            'visibility' => [
                'desktop' => (bool) ($state['visibility']['desktop'] ?? true),
                'mobile' => (bool) ($state['visibility']['mobile'] ?? true),
            ],
            'colors' => $colors,
        ];
    }

    /**
     * @param  array<string, mixed>  $field
     * @param  array{site: Site, anchors: array<string, string>}  $context
     */
    private static function field(string $name, array $field, array $context): Component
    {
        $label = fn (): string => __($field['label']);
        $required = (bool) ($field['required'] ?? false);

        return match ($field['type']) {
            'text' => TextInput::make($name)->label($label)->required($required)->maxLength($field['max'] ?? 255)->live(debounce: 700),
            'textarea' => Textarea::make($name)->label($label)->required($required)->maxLength($field['max'] ?? 2000)->rows(3)->autosize()->live(debounce: 700),
            'button' => Fieldset::make($label)->statePath($name)->columns(1)->schema([
                TextInput::make('text')->label(fn (): string => __('components.link.text'))->maxLength($field['max'] ?? 60)->live(debounce: 700),
                ...self::linkFields($context),
            ]),
            'link' => Fieldset::make($label)->statePath($name)->columns(1)->schema(self::linkFields($context)),
            'image' => Group::make([
                FileUpload::make('path')
                    ->label($label)
                    ->image()
                    ->acceptedFileTypes(self::IMAGE_TYPES)
                    ->disk('s3-public')
                    ->visibility('public')
                    ->directory(BlockData::imageDirectory($context['site']))
                    ->maxSize(5120)
                    ->live(),
                TextInput::make('alt')->label(fn (): string => __('components.image.alt'))->maxLength(150)->live(debounce: 700),
            ])->statePath($name),
            'repeater' => Repeater::make($name)
                ->label($label)
                ->schema(array_map(
                    fn (string $subName, array $subField): Component => self::field($subName, $subField, $context),
                    array_keys($field['fields']),
                    $field['fields'],
                ))
                ->minItems($field['min'] ?? 0)
                ->maxItems($field['max'] ?? 12)
                ->reorderableWithDragAndDrop(false)
                ->reorderableWithButtons()
                ->collapsible()
                ->itemLabel(fn (array $state): ?string => is_string($state[$field['item_label'] ?? ''] ?? null) ? $state[$field['item_label']] : null)
                ->addActionLabel(fn (): string => __('editor.actions.add_item'))
                ->live(),
            'select' => Select::make($name)
                ->label($label)
                ->options(fn (): array => array_map(fn (string $key): string => __($key), $field['options']))
                ->selectablePlaceholder(false)
                ->live(),
            'toggle' => Toggle::make($name)->label($label)->live(),
            'menu' => Select::make($name)
                ->label($label)
                ->options(fn (): array => $context['site']->menus()->orderBy('name')->pluck('name', 'id')->all())
                ->placeholder(fn (): string => __('editor.fields.none'))
                ->helperText(fn (): string => __('editor.fields.menu_helper'))
                ->live(),
            'form' => Select::make($name)
                ->label($label)
                ->options(fn (): array => $context['site']->forms()->orderBy('name')->pluck('name', 'id')->all())
                ->placeholder(fn (): string => __('editor.fields.none'))
                ->helperText(fn (): string => __('editor.fields.form_helper'))
                ->live(),
        };
    }

    /**
     * @param  array{site: Site, anchors: array<string, string>}  $context
     * @return list<Component>
     */
    private static function linkFields(array $context): array
    {
        $site = $context['site'];

        return [
            Select::make('type')
                ->label(fn (): string => __('components.link.type'))
                ->options(fn (): array => collect(BlockData::LINK_TYPES)->mapWithKeys(fn (string $type): array => [$type => __("components.link.types.{$type}")])->all())
                ->selectablePlaceholder(false)
                ->live(),
            Select::make('anchor')
                ->label(fn (): string => __('components.link.target_anchor'))
                ->options($context['anchors'])
                ->visible(fn (Get $get): bool => $get('type') === 'anchor')
                ->live(),
            Select::make('page')
                ->label(fn (): string => __('components.link.target_page'))
                ->options(fn (): array => $site->pages()->orderBy('path')->get()
                    ->mapWithKeys(fn (Page $page): array => [$page->id => "{$page->publicPath()} · {$page->title}"])->all())
                ->visible(fn (Get $get): bool => $get('type') === 'page')
                ->live(),
            TextInput::make('url')
                ->label(fn (): string => __('components.link.target_url'))
                ->helperText(fn (): string => __('components.link.url_helper'))
                ->maxLength(2048)
                ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                    if (filled($value) && ! BlockData::isSafeUrl((string) $value)) {
                        $fail(__('components.validation.link'));
                    }
                })
                ->visible(fn (Get $get): bool => $get('type') === 'url')
                ->live(onBlur: true),
            Toggle::make('new_tab')
                ->label(fn (): string => __('components.link.new_tab'))
                ->visible(fn (Get $get): bool => $get('type') === 'url')
                ->live(),
        ];
    }

    private static function colorField(string $slot, string $defaultToken): Grid
    {
        return Grid::make(['default' => 3])->statePath($slot)->schema([
            Select::make('choice')
                ->label(fn (): string => __("components.colors.{$slot}"))
                ->options(fn (): array => [
                    '' => __('editor.colors.from_theme', ['token' => __("themes.colors.{$defaultToken}")]),
                    ...collect(Theme::DEFAULT_COLORS)->keys()->mapWithKeys(fn (string $token): array => ['token:'.$token => __("themes.colors.{$token}")])->all(),
                    'custom' => __('editor.colors.custom'),
                ])
                ->selectablePlaceholder(false)
                ->columnSpan(2)
                ->live(),
            ColorPicker::make('hex')
                ->label(fn (): string => __('editor.colors.hex'))
                ->regex('/^#[0-9A-Fa-f]{6}$/')
                ->visible(fn (Get $get): bool => $get('choice') === 'custom')
                ->live(debounce: 500),
        ]);
    }

    /**
     * "N · Label" options for every other block of the page.
     *
     * @param  list<array<string, mixed>>  $blocks
     * @return array<string, string>
     */
    private static function anchorOptions(array $blocks, string $blockId): array
    {
        $registry = app(ComponentRegistry::class);
        $options = [];

        foreach ($blocks as $index => $block) {
            if (($block['id'] ?? null) !== $blockId) {
                $options[$block['id']] = ($index + 1).' · '.($registry->find((string) $block['component'])?->label() ?? $block['component']);
            }
        }

        return $options;
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private static function valueToState(array $field, mixed $value): mixed
    {
        return match ($field['type']) {
            'button' => ['text' => $value['text'] ?? null, ...self::linkToState($value['link'] ?? null)],
            'link' => self::linkToState($value),
            'image' => ['path' => $value['path'] ?? null, 'alt' => $value['alt'] ?? null],
            'repeater' => array_map(
                fn (array $item): array => collect($field['fields'])->map(fn (array $subField, string $name): mixed => self::valueToState($subField, $item[$name] ?? null))->all(),
                array_values(array_filter((array) $value, 'is_array')),
            ),
            default => $value,
        };
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private static function stateToValue(array $field, mixed $state): mixed
    {
        return match ($field['type']) {
            'button' => ['text' => $state['text'] ?? null, 'link' => self::stateToLink($state)],
            'link' => self::stateToLink($state),
            'image' => ['path' => $state['path'] ?? null, 'alt' => $state['alt'] ?? null],
            'repeater' => array_values(array_map(
                fn (array $item): array => collect($field['fields'])->map(fn (array $subField, string $name): mixed => self::stateToValue($subField, $item[$name] ?? null))->all(),
                array_filter((array) $state, 'is_array'),
            )),
            default => $state,
        };
    }

    /**
     * @return array{type: string, anchor: mixed, page: mixed, url: mixed, new_tab: bool}
     */
    private static function linkToState(mixed $link): array
    {
        $link = BlockData::normalizeLink($link);

        return [
            'type' => $link['type'],
            'anchor' => $link['type'] === 'anchor' ? $link['target'] : null,
            'page' => $link['type'] === 'page' ? $link['target'] : null,
            'url' => $link['type'] === 'url' ? $link['target'] : null,
            'new_tab' => $link['new_tab'],
        ];
    }

    /**
     * @return array{type: string, target: mixed, new_tab: bool}
     */
    private static function stateToLink(mixed $state): array
    {
        $state = is_array($state) ? $state : [];
        $type = (string) ($state['type'] ?? 'none');

        return [
            'type' => $type,
            'target' => match ($type) {
                'anchor' => $state['anchor'] ?? null,
                'page' => $state['page'] ?? null,
                'url' => $state['url'] ?? null,
                default => null,
            },
            'new_tab' => (bool) ($state['new_tab'] ?? false),
        ];
    }
}
