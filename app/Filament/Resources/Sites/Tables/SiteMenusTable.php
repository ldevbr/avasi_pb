<?php

namespace App\Filament\Resources\Sites\Tables;

use App\Actions\CreateMenu;
use App\Actions\DuplicateMenu;
use App\Actions\SaveMenuItems;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Site;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Menus of one site, with the item editor (items and one level of
 * sub-items, ordered with ↑ ↓).
 */
class SiteMenusTable
{
    public static function configure(Table $table, Site $site): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('items'))
            ->paginated(false)
            ->emptyStateHeading(fn (): string => __('menus.empty.heading'))
            ->emptyStateDescription(fn (): string => __('menus.empty.description'))
            ->columns([
                TextColumn::make('name')->label(fn (): string => __('menus.fields.name'))->weight('semibold')->searchable(),
                TextColumn::make('items_count')->label(fn (): string => __('menus.fields.items'))->numeric(),
                TextColumn::make('updated_at')->label(fn (): string => __('pages.fields.updated_at'))->since(),
            ])
            ->headerActions([
                Action::make('createMenu')
                    ->label(fn (): string => __('menus.actions.create'))
                    ->icon(Heroicon::OutlinedPlus)
                    ->authorize('create', Menu::class)
                    ->schema([TextInput::make('name')->label(fn (): string => __('menus.fields.name'))->required()->maxLength(60)])
                    ->action(function (array $data) use ($site): void {
                        app(CreateMenu::class)->handle($site, $data['name']);

                        Notification::make()->title(__('menus.notifications.created'))->success()->send();
                    }),
            ])
            ->recordActions([
                self::itemsAction($site),
                ActionGroup::make([
                    Action::make('rename')
                        ->label(fn (): string => __('menus.actions.rename'))
                        ->icon(Heroicon::OutlinedPencil)
                        ->authorize('update')
                        ->fillForm(fn (Menu $record): array => ['name' => $record->name])
                        ->schema([TextInput::make('name')->label(fn (): string => __('menus.fields.name'))->required()->maxLength(60)])
                        ->action(fn (array $data, Menu $record) => $record->update(['name' => trim($data['name'])])),
                    Action::make('duplicate')
                        ->label(fn (): string => __('menus.actions.duplicate'))
                        ->icon(Heroicon::OutlinedDocumentDuplicate)
                        ->authorize('create', Menu::class)
                        ->action(function (Menu $record): void {
                            app(DuplicateMenu::class)->handle($record);

                            Notification::make()->title(__('menus.notifications.duplicated'))->success()->send();
                        }),
                    Action::make('delete')
                        ->label(fn (): string => __('menus.actions.delete'))
                        ->icon(Heroicon::OutlinedTrash)
                        ->color('danger')
                        ->authorize('delete')
                        ->requiresConfirmation()
                        ->modalHeading(fn (): string => __('menus.actions.delete_heading'))
                        ->modalDescription(fn (): string => __('menus.actions.delete_description'))
                        ->action(function (Menu $record): void {
                            $record->delete();

                            Notification::make()->title(__('menus.notifications.deleted'))->success()->send();
                        }),
                ]),
            ]);
    }

    private static function itemsAction(Site $site): Action
    {
        return Action::make('items')
            ->label(fn (): string => __('menus.actions.edit_items'))
            ->icon(Heroicon::OutlinedListBullet)
            ->button()
            ->outlined()
            ->authorize('update')
            ->slideOver()
            ->modalWidth(Width::FourExtraLarge)
            ->modalHeading(fn (Menu $record): string => __('menus.items_heading', ['menu' => $record->name]))
            ->modalDescription(fn (): string => __('menus.subheading'))
            ->modalSubmitActionLabel(fn (): string => __('menus.actions.save_items'))
            ->fillForm(fn (Menu $record): array => ['items' => $record->rootItems()->get()->map(fn (MenuItem $item): array => [
                ...self::itemState($item),
                'children' => $item->children->map(fn (MenuItem $child): array => self::itemState($child))->all(),
            ])->all()])
            ->schema([
                Repeater::make('items')
                    ->hiddenLabel()
                    ->schema([
                        ...self::itemFields($site),
                        Repeater::make('children')
                            ->label(fn (): string => __('menus.fields.children'))
                            ->schema(self::itemFields($site))
                            ->reorderableWithDragAndDrop(false)
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->collapsed()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                            ->addActionLabel(fn (): string => __('menus.actions.add_child'))
                            ->defaultItems(0),
                    ])
                    ->reorderableWithDragAndDrop(false)
                    ->reorderableWithButtons()
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                    ->addActionLabel(fn (): string => __('menus.actions.add_item'))
                    ->defaultItems(0),
            ])
            ->action(function (array $data, Menu $record): void {
                app(SaveMenuItems::class)->handle($record, array_map(
                    fn (array $item): array => [...$item, 'children' => array_values($item['children'] ?? [])],
                    array_values($data['items'] ?? []),
                ));

                Notification::make()->title(__('menus.notifications.saved'))->success()->send();
            });
    }

    /**
     * @return array<string, mixed>
     */
    private static function itemState(MenuItem $item): array
    {
        return $item->only(['label', 'link_type', 'page_id', 'anchor', 'url', 'new_tab', 'style', 'show_desktop', 'show_mobile']);
    }

    /**
     * @return list<Component>
     */
    private static function itemFields(Site $site): array
    {
        return [
            Grid::make(['default' => 1, 'md' => 2])->schema([
                TextInput::make('label')->label(fn (): string => __('menus.fields.label'))->required()->maxLength(60)->live(onBlur: true),
                ToggleButtons::make('link_type')
                    ->label(fn (): string => __('menus.fields.link_type'))
                    ->options(fn (): array => collect(SaveMenuItems::LINK_TYPES)->mapWithKeys(fn (string $type): array => [$type => __("menus.link_types.{$type}")])->all())
                    ->default('page')
                    ->inline()
                    ->grouped()
                    ->live(),
                Select::make('page_id')
                    ->label(fn (): string => __('menus.fields.page'))
                    ->options(fn (): array => $site->pages()->orderBy('path')->get()->mapWithKeys(fn (Page $page): array => [$page->id => "{$page->publicPath()} · {$page->title}"])->all())
                    ->visible(fn (Get $get): bool => $get('link_type') === 'page')
                    ->required(fn (Get $get): bool => $get('link_type') === 'page'),
                TextInput::make('anchor')
                    ->label(fn (): string => __('menus.fields.anchor'))
                    ->helperText(fn (): string => __('menus.helpers.anchor'))
                    ->prefix('#')
                    ->visible(fn (Get $get): bool => $get('link_type') === 'anchor')
                    ->required(fn (Get $get): bool => $get('link_type') === 'anchor'),
                TextInput::make('url')
                    ->label(fn (): string => __('menus.fields.url'))
                    ->helperText(fn (): string => __('components.link.url_helper'))
                    ->visible(fn (Get $get): bool => $get('link_type') === 'url')
                    ->required(fn (Get $get): bool => $get('link_type') === 'url'),
                ToggleButtons::make('style')
                    ->label(fn (): string => __('menus.fields.style'))
                    ->options(fn (): array => ['link' => __('menus.styles.link'), 'button' => __('menus.styles.button')])
                    ->default('link')
                    ->inline()
                    ->grouped(),
            ]),
            Grid::make(['default' => 3])->schema([
                Toggle::make('new_tab')->label(fn (): string => __('components.link.new_tab'))->visible(fn (Get $get): bool => $get('link_type') === 'url'),
                Checkbox::make('show_desktop')->label(fn (): string => __('editor.device.desktop'))->default(true),
                Checkbox::make('show_mobile')->label(fn (): string => __('editor.device.mobile'))->default(true),
            ]),
        ];
    }
}
