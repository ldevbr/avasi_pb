<?php

namespace App\Filament\Resources\Sites\Tables;

use App\Actions\CreatePage;
use App\Actions\DeletePage;
use App\Actions\DuplicatePage;
use App\Actions\SetHomePage;
use App\Actions\UnpublishPage;
use App\Actions\UpdatePageSettings;
use App\Enums\PageDeliveryMode;
use App\Enums\PageState;
use App\Filament\Pages\PageEditor;
use App\Filament\Resources\Contexts\ContextResource;
use App\Filament\Resources\Pages\Pages\ManagePageVariants;
use App\Models\Page;
use App\Models\Site;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Js;
use Illuminate\Support\Number;
use Livewire\Component;

/**
 * Pages of one site, with the page actions of the reference screen.
 */
class SitePagesTable
{
    public static function configure(Table $table, Site $site): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query
                ->withState()
                ->with('variants')
                ->withSum(['stats as visits_7d' => fn (Builder $stats) => $stats->where('date', '>=', now()->subDays(6)->toDateString())], 'visits')
                ->withSum(['stats as conversions_7d' => fn (Builder $stats) => $stats->where('date', '>=', now()->subDays(6)->toDateString())], 'conversions')
                ->orderByDesc('is_home')
                ->orderBy('path'))
            ->paginated(false)
            ->emptyStateHeading(fn (): string => __('pages.empty.heading'))
            ->emptyStateDescription(fn (): string => __('pages.empty.description'))
            ->recordUrl(fn (Page $record): ?string => Auth::user()?->can('update', $record) ? PageEditor::getUrl(['record' => $record]) : null)
            ->columns([
                TextColumn::make('path')
                    ->label(fn (): string => __('pages.fields.address'))
                    ->formatStateUsing(fn (Page $record): string => $record->publicPath())
                    ->fontFamily(FontFamily::Mono)
                    ->weight('semibold')
                    ->icon(fn (Page $record): ?Heroicon => $record->is_home ? Heroicon::OutlinedHome : null)
                    ->tooltip(fn (Page $record): ?string => $record->is_home ? __('pages.home_badge') : null)
                    ->description(fn (Page $record): string => $record->title)
                    ->searchable(['path', 'title']),
                TextColumn::make('variants_summary')
                    ->label(fn (): string => __('pages.fields.variants'))
                    ->state(fn (Page $record): string => $record->delivery_mode === PageDeliveryMode::Single
                        ? $record->variants->pluck('key')->implode(' · ')
                        : $record->variants->map(fn ($variant): string => "{$variant->key} {$variant->weight}%")->implode(' · ')),
                TextColumn::make('delivery_mode')
                    ->label(fn (): string => __('pages.fields.delivery'))
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (PageDeliveryMode $state): string => $state->label()),
                TextColumn::make('state')
                    ->label(fn (): string => __('pages.fields.status'))
                    ->state(fn (Page $record): PageState => $record->state())
                    ->badge()
                    ->formatStateUsing(fn (PageState $state): string => $state->label())
                    ->color(fn (PageState $state): string => $state->color()),
                TextColumn::make('visits_7d')
                    ->label(fn (): string => __('pages.fields.visits'))
                    ->numeric()
                    ->placeholder('—'),
                TextColumn::make('conversion_7d')
                    ->label(fn (): string => __('pages.fields.conversion'))
                    ->state(fn (Page $record): ?string => (int) $record->visits_7d > 0 ? Number::percentage(100 * (int) $record->conversions_7d / (int) $record->visits_7d, 1) : null)
                    ->placeholder('—'),
                TextColumn::make('updated_at')
                    ->label(fn (): string => __('pages.fields.updated_at'))
                    ->since()
                    ->dateTimeTooltip(fn (): string => __('common.datetime_format')),
            ])
            ->headerActions([
                self::createAction($site),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label(fn (): string => __('pages.actions.edit'))
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->button()
                    ->outlined()
                    ->authorize('update')
                    ->url(fn (Page $record): string => PageEditor::getUrl(['record' => $record])),
                Action::make('variants')
                    ->label(fn (): string => __('pages.actions.variants'))
                    ->button()
                    ->outlined()
                    ->authorize('update')
                    ->url(fn (Page $record): string => ManagePageVariants::getUrl(['record' => $record])),
                ActionGroup::make([
                    Action::make('viewLive')
                        ->label(fn (): string => __('pages.actions.view_live'))
                        ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                        ->visible(fn (Page $record): bool => self::liveUrl($site, $record) !== null)
                        ->url(fn (Page $record): ?string => self::liveUrl($site, $record), shouldOpenInNewTab: true),
                    Action::make('copyLink')
                        ->label(fn (): string => __('pages.actions.copy_link'))
                        ->icon(Heroicon::OutlinedClipboardDocument)
                        ->visible(fn (): bool => $site->primaryDomain !== null)
                        ->alpineClickHandler(fn (Page $record): string => 'window.navigator.clipboard.writeText('.Js::from($site->primaryDomain?->url($record->publicPath())).');'
                            .' new FilamentNotification().title('.Js::from(__('pages.notifications.link_copied')).').success().send()'),
                    self::seoAction(),
                    ContextResource::linkContextsAction(),
                    Action::make('duplicate')
                        ->label(fn (): string => __('pages.actions.duplicate'))
                        ->icon(Heroicon::OutlinedDocumentDuplicate)
                        ->authorize('create')
                        ->action(function (Page $record): void {
                            app(DuplicatePage::class)->handle($record, Auth::user());

                            Notification::make()->title(__('pages.notifications.duplicated'))->success()->send();
                        }),
                    Action::make('setHome')
                        ->label(fn (): string => __('pages.actions.set_home'))
                        ->icon(Heroicon::OutlinedHome)
                        ->authorize('update')
                        ->visible(fn (Page $record): bool => ! $record->is_home)
                        ->requiresConfirmation()
                        ->modalHeading(fn (): string => __('pages.actions.set_home'))
                        ->modalDescription(fn (Page $record): string => __('pages.actions.set_home_description', ['path' => $record->path]))
                        ->action(function (Page $record): void {
                            app(SetHomePage::class)->handle($record);

                            Notification::make()->title(__('pages.notifications.home_set'))->success()->send();
                        }),
                    Action::make('history')
                        ->label(fn (): string => __('pages.actions.history'))
                        ->icon(Heroicon::OutlinedClock)
                        ->authorize('update')
                        ->url(fn (Page $record): string => PageEditor::getUrl(['record' => $record, 'history' => 1])),
                    Action::make('unpublish')
                        ->label(fn (): string => __('pages.actions.unpublish'))
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->authorize('publish')
                        ->visible(fn (Page $record): bool => $record->isPublished())
                        ->requiresConfirmation()
                        ->modalHeading(fn (): string => __('pages.actions.unpublish_heading'))
                        ->modalDescription(fn (): string => __('pages.actions.unpublish_description'))
                        ->action(function (Page $record): void {
                            app(UnpublishPage::class)->handle($record, Auth::user());

                            Notification::make()->title(__('pages.notifications.unpublished'))->success()->send();
                        }),
                    Action::make('delete')
                        ->label(fn (): string => __('pages.actions.delete'))
                        ->icon(Heroicon::OutlinedTrash)
                        ->color('danger')
                        ->authorize('delete')
                        ->requiresConfirmation()
                        ->modalHeading(fn (): string => __('pages.actions.delete_heading'))
                        ->modalDescription(fn (): string => __('pages.actions.delete_description'))
                        ->action(function (Page $record): void {
                            app(DeletePage::class)->handle($record);

                            Notification::make()->title(__('pages.notifications.deleted'))->success()->send();
                        }),
                ]),
            ]);
    }

    /**
     * Public URL of a published page on the site's primary domain.
     */
    public static function liveUrl(Site $site, Page $page): ?string
    {
        $primary = $site->primaryDomain;

        return $primary?->isActive() && ! $site->isArchived() && $page->isPublished() ? $primary->url($page->publicPath()) : null;
    }

    /**
     * Validation rule backed by CreatePage::pathError().
     */
    public static function pathRule(Site $site, ?Page $ignore = null): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($site, $ignore): void {
            $error = CreatePage::pathError($site, (string) $value, $ignore);

            if ($error !== null) {
                $fail(__($error));
            }
        };
    }

    private static function createAction(Site $site): Action
    {
        return Action::make('createPage')
            ->label(fn (): string => __('pages.actions.create'))
            ->icon(Heroicon::OutlinedPlus)
            ->authorize('create', Page::class)
            ->modalHeading(fn (): string => __('pages.actions.create'))
            ->modalDescription(fn (): string => $site->name)
            ->modalSubmitActionLabel(fn (): string => __('pages.actions.create_submit'))
            ->schema([
                TextInput::make('path')
                    ->label(fn (): string => __('pages.fields.address'))
                    ->prefix(fn (): string => ($site->primaryDomain?->hostname ?? '').'/')
                    ->placeholder(fn (): string => __('pages.placeholders.path'))
                    ->required()
                    ->maxLength(200)
                    ->rule(fn (): Closure => self::pathRule($site)),
                TextInput::make('title')
                    ->label(fn (): string => __('pages.fields.title'))
                    ->helperText(fn (): string => __('pages.helpers.title'))
                    ->required()
                    ->maxLength(255),
                Radio::make('start')
                    ->label(fn (): string => __('pages.fields.start'))
                    ->options(fn (): array => [
                        'blank' => __('pages.start.blank'),
                        'duplicate' => __('pages.start.duplicate'),
                    ])
                    ->default('blank')
                    ->live(),
                Select::make('source')
                    ->label(fn (): string => __('pages.fields.source'))
                    ->options(fn (): array => $site->pages()->orderBy('path')->get()->mapWithKeys(fn (Page $page): array => [$page->id => "{$page->publicPath()} · {$page->title}"])->all())
                    ->visible(fn (Get $get): bool => $get('start') === 'duplicate')
                    ->required(fn (Get $get): bool => $get('start') === 'duplicate'),
            ])
            ->action(function (array $data, Component $livewire) use ($site): void {
                $source = ($data['start'] ?? 'blank') === 'duplicate' ? $site->pages()->find($data['source'] ?? null) : null;
                $page = app(CreatePage::class)->handle($site, $data['path'], $data['title'], $source, Auth::user());

                $livewire->redirect(PageEditor::getUrl(['record' => $page]));
            });
    }

    private static function seoAction(): Action
    {
        return Action::make('seo')
            ->label(fn (): string => __('pages.actions.seo'))
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->authorize('update')
            ->modalHeading(fn (): string => __('pages.actions.seo'))
            ->fillForm(fn (Page $record): array => [
                'path' => $record->path,
                'title' => $record->title,
                'meta_description' => $record->meta_description,
                'noindex' => $record->noindex,
            ])
            ->schema(fn (Page $record): array => [
                TextInput::make('path')
                    ->label(fn (): string => __('pages.fields.address'))
                    ->required()
                    ->maxLength(200)
                    ->rule(fn (): Closure => self::pathRule($record->site, $record))
                    ->helperText(fn (): ?string => $record->is_home ? __('pages.helpers.home_path') : null),
                TextInput::make('title')
                    ->label(fn (): string => __('pages.fields.title'))
                    ->required()
                    ->maxLength(255),
                Textarea::make('meta_description')
                    ->label(fn (): string => __('pages.fields.meta_description'))
                    ->helperText(fn (): string => __('pages.helpers.meta_description'))
                    ->rows(3)
                    ->maxLength(320),
                Toggle::make('noindex')
                    ->label(fn (): string => __('pages.fields.noindex'))
                    ->helperText(fn (): string => __('pages.helpers.noindex')),
            ])
            ->action(function (array $data, Page $record): void {
                app(UpdatePageSettings::class)->handle($record, $data);

                Notification::make()->title(__('pages.notifications.seo_saved'))->success()->send();
            });
    }
}
