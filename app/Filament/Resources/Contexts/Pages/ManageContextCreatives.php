<?php

namespace App\Filament\Resources\Contexts\Pages;

use App\Actions\AddCreative;
use App\Actions\DiscardCreative;
use App\Actions\LinkCreativeToContexts;
use App\Actions\SetCreativeReference;
use App\Actions\StartCreativeSearch;
use App\Actions\UpdateCreative;
use App\Contracts\CreativeLibrary;
use App\Enums\CreativeOwner;
use App\Enums\CreativeResult;
use App\Enums\CreativeSearchStatus;
use App\Enums\CreativeSearchType;
use App\Enums\CreativeSource;
use App\Filament\Resources\Contexts\ContextResource;
use App\Models\Context;
use App\Models\Creative;
use App\Models\CreativeSearch;
use App\Support\ContextTree;
use App\Support\FileTypeRules;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Resources\Concerns\HasTabs;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Creatives of a context as ad library cards: catalogued, new from the
 * last search and discarded. "Remove" discards: the ad never comes back.
 */
class ManageContextCreatives extends Page implements HasTable
{
    use HasTabs, InteractsWithRecord, InteractsWithTable;

    protected static string $resource = ContextResource::class;

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);

        abort_unless(Auth::user()?->can('view', $this->getRecord()) && Auth::user()->can('viewAny', Creative::class), 403);

        $this->loadDefaultActiveTab();
    }

    /**
     * @return array<string, mixed>
     */
    protected function queryString(): array
    {
        return ['activeTab' => ['except' => 'catalogued']];
    }

    public function context(): Context
    {
        /** @var Context $context */
        $context = $this->getRecord();

        return $context;
    }

    public function getTitle(): string|Htmlable
    {
        return __('creatives.title', ['name' => $this->context()->name]);
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('creatives.subheading');
    }

    /**
     * @return array<string, string>
     */
    public function getBreadcrumbs(): array
    {
        $breadcrumbs = [ContextResource::getUrl('index') => __('contexts.plural')];

        foreach ($this->context()->chain() as $node) {
            $breadcrumbs[ViewContext::getUrl(['record' => $node])] = $node->name;
        }

        $breadcrumbs[] = __('creatives.plural');

        return $breadcrumbs;
    }

    private function latestSearch(): ?CreativeSearch
    {
        return CreativeSearch::query()->where('context_id', $this->context()->id)->where('status', CreativeSearchStatus::Completed)->latest('id')->first();
    }

    private function baseQuery(): Builder
    {
        return Creative::query()->inContext($this->context());
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'catalogued';
    }

    public function getTabs(): array
    {
        $latest = $this->latestSearch();

        return [
            'catalogued' => Tab::make(__('creatives.tabs.catalogued'))
                ->badge($this->baseQuery()->catalogued()->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->catalogued()),
            'new' => Tab::make(__('creatives.tabs.new'))
                ->badge($latest !== null ? $this->baseQuery()->catalogued()->where('creative_search_id', $latest->id)->count() : 0)
                ->visible($latest !== null)
                ->modifyQueryUsing(fn (Builder $query) => $query->catalogued()->where('creative_search_id', $latest?->id ?? 0)),
            'discarded' => Tab::make(__('creatives.tabs.discarded'))
                ->badge($this->baseQuery()->whereNotNull('discarded_at')->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('discarded_at')),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            $this->getTabsContentComponent(),
            EmbeddedTable::make(),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->historyAction(),
            $this->addAction(),
            $this->searchAction(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => $this->baseQuery()->with(['media', 'linkedContexts', 'context']))
            ->modifyQueryUsing($this->modifyQueryWithActiveTab(...))
            ->columns([
                View::make('filament.creatives.card'),
            ])
            ->contentGrid(['md' => 2, 'xl' => 3])
            ->defaultSort(fn (Builder $query) => $query->orderByDesc('started_at')->orderByDesc('id'))
            ->filters([
                SelectFilter::make('owner')
                    ->label(fn (): string => __('creatives.fields.owner'))
                    ->options(fn (): array => collect(CreativeOwner::cases())->mapWithKeys(fn (CreativeOwner $owner): array => [$owner->value => $owner->label()])->all()),
                SelectFilter::make('advertiser')
                    ->label(fn (): string => __('creatives.fields.advertiser'))
                    ->options(fn (): array => $this->baseQuery()->distinct()->orderBy('advertiser')->pluck('advertiser', 'advertiser')->all())
                    ->searchable(),
                SelectFilter::make('media_type')
                    ->label(fn (): string => __('creatives.fields.format'))
                    ->options(fn (): array => collect(Creative::MEDIA_TYPES)->mapWithKeys(fn (string $type): array => [$type => __('creatives.media_types.'.$type)])->all()),
                SelectFilter::make('angle')
                    ->label(fn (): string => __('creatives.fields.angle'))
                    ->options(fn (): array => $this->baseQuery()->whereNotNull('angle')->distinct()->orderBy('angle')->pluck('angle', 'angle')->all()),
                Filter::make('period')
                    ->schema([
                        Select::make('days')
                            ->label(fn (): string => __('creatives.fields.period'))
                            ->options(fn (): array => collect([30, 90, 365])->mapWithKeys(fn (int $days): array => [$days => __('creatives.last_days', ['days' => $days])])->all())
                            ->placeholder(fn (): string => __('creatives.any_period')),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => filled($data['days'] ?? null) ? $query->where('started_at', '>=', now()->subDays((int) $data['days'])->startOfDay()) : $query),
                TernaryFilter::make('is_active')
                    ->label(fn (): string => __('creatives.fields.status'))
                    ->trueLabel(fn (): string => __('creatives.active'))
                    ->falseLabel(fn (): string => __('creatives.inactive')),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(['default' => 2, 'md' => 3, 'xl' => 6])
            ->recordActions([
                $this->classifyAction(),
                $this->restoreAction(),
                ActionGroup::make([
                    $this->toggleOwnerAction(),
                    $this->referenceAction(),
                    $this->linkAction(),
                    $this->editAction(),
                    $this->discardAction(),
                ]),
            ])
            ->paginated([12, 24, 48])
            ->defaultPaginationPageOption(12)
            ->emptyStateIcon('heroicon-o-megaphone')
            ->emptyStateHeading(fn (): string => __('creatives.empty.heading'))
            ->emptyStateDescription(fn (): string => __('creatives.empty.description'));
    }

    /**
     * Recount the tab badges after a change in this request.
     */
    private function refreshTabs(): void
    {
        unset($this->cachedTabs);
    }

    private function canUpdate(): bool
    {
        return Auth::user()?->can('update', $this->context()) && Auth::user()->can('create', Creative::class);
    }

    private function searchAction(): Action
    {
        $library = app(CreativeLibrary::class);

        return Action::make('search')
            ->label(fn (): string => __('creatives.actions.search'))
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->visible(fn (): bool => $library->isConfigured() && (Auth::user()?->can('sync', Creative::class) ?? false))
            ->modalHeading(fn (): string => __('creatives.actions.search'))
            ->modalDescription(fn (): string => __('creatives.search.description'))
            ->modalSubmitActionLabel(fn (): string => __('creatives.actions.run_search'))
            ->fillForm(fn (): array => ['search_type' => CreativeSearchType::Keyword->value, 'country' => $this->context()->chain()->reverse()->first(fn (Context $node): bool => filled($node->country))?->country ?? 'BR', 'active_only' => true])
            ->schema([
                ToggleButtons::make('search_type')
                    ->label(fn (): string => __('creatives.search.type'))
                    ->options(fn (): array => collect(CreativeSearchType::cases())->mapWithKeys(fn (CreativeSearchType $type): array => [$type->value => $type->label()])->all())
                    ->inline()
                    ->required()
                    ->live(),
                TextInput::make('term')
                    ->label(fn (Get $get): string => __($get('search_type') === CreativeSearchType::Page->value ? 'creatives.search.page' : 'creatives.search.term'))
                    ->placeholder(fn (Get $get): string => __($get('search_type') === CreativeSearchType::Page->value ? 'creatives.search.page_placeholder' : 'creatives.search.term_placeholder'))
                    ->helperText(fn (Get $get): ?string => $get('search_type') === CreativeSearchType::Page->value ? __('creatives.search.page_help') : null)
                    ->required()
                    ->minLength(2)
                    ->maxLength(fn (Get $get): int => $get('search_type') === CreativeSearchType::Page->value ? 2048 : 120),
                Grid::make(['default' => 3])->schema([
                    TextInput::make('country')
                        ->label(fn (): string => __('creatives.search.country'))
                        ->required()
                        ->length(2)
                        ->alpha(),
                    Select::make('platform')
                        ->label(fn (): string => __('creatives.fields.platforms'))
                        ->options(fn (): array => collect(['facebook', 'instagram'])->mapWithKeys(fn (string $platform): array => [$platform => __('creatives.platforms.'.$platform)])->all())
                        ->placeholder(fn (): string => __('creatives.search.all_platforms')),
                    Toggle::make('active_only')
                        ->label(fn (): string => __('creatives.search.active_only'))
                        ->inline(false),
                ]),
            ])
            ->action(function (array $data): void {
                app(StartCreativeSearch::class)->handle($this->context(), Auth::user(), $data);

                Notification::make()->title(__('creatives.notifications.search_started'))->body(__('creatives.notifications.search_started_body'))->success()->send();
            });
    }

    private function historyAction(): Action
    {
        return Action::make('history')
            ->label(fn (): string => __('creatives.actions.history'))
            ->icon(Heroicon::OutlinedClock)
            ->color('gray')
            ->visible(fn (): bool => CreativeSearch::query()->where('context_id', $this->context()->id)->exists())
            ->modalHeading(fn (): string => __('creatives.actions.history'))
            ->modalContent(fn () => view('filament.creatives.searches', [
                'searches' => CreativeSearch::query()->where('context_id', $this->context()->id)->with('user')->latest('id')->limit(50)->get(),
            ]))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel(fn (): string => __('contexts.actions.close'));
    }

    /**
     * @return list<mixed>
     */
    private function contentFields(): array
    {
        return [
            Grid::make(['default' => 1, 'sm' => 2])->schema([
                TextInput::make('advertiser')
                    ->label(fn (): string => __('creatives.fields.advertiser'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('external_id')
                    ->label(fn (): string => __('creatives.fields.external_id'))
                    ->maxLength(120),
                Textarea::make('body')
                    ->label(fn (): string => __('creatives.fields.body'))
                    ->rows(3)
                    ->maxLength(5000)
                    ->columnSpanFull(),
                TextInput::make('headline')
                    ->label(fn (): string => __('creatives.fields.headline'))
                    ->maxLength(255),
                TextInput::make('cta')
                    ->label(fn (): string => __('creatives.fields.cta'))
                    ->placeholder(fn (): string => __('creatives.placeholders.cta'))
                    ->maxLength(60),
                TextInput::make('link')
                    ->label(fn (): string => __('creatives.fields.link'))
                    ->url()
                    ->maxLength(2048),
                TextInput::make('details_url')
                    ->label(fn (): string => __('creatives.fields.details_url'))
                    ->helperText(fn (): string => __('creatives.help.details_url'))
                    ->url()
                    ->maxLength(2048),
                CheckboxList::make('platforms')
                    ->label(fn (): string => __('creatives.fields.platforms'))
                    ->options(fn (): array => collect(Creative::PLATFORMS)->mapWithKeys(fn (string $platform): array => [$platform => __('creatives.platforms.'.$platform)])->all())
                    ->columns(3)
                    ->columnSpanFull(),
                DatePicker::make('started_at')
                    ->label(fn (): string => __('creatives.fields.started_at'))
                    ->maxDate(now()),
                Toggle::make('is_active')
                    ->label(fn (): string => __('creatives.active'))
                    ->default(true)
                    ->inline(false),
                ToggleButtons::make('media_type')
                    ->label(fn (): string => __('creatives.fields.format'))
                    ->options(fn (): array => collect(Creative::MEDIA_TYPES)->mapWithKeys(fn (string $type): array => [$type => __('creatives.media_types.'.$type)])->all())
                    ->inline(),
                SpatieMediaLibraryFileUpload::make('media')
                    ->label(fn (): string => __('creatives.fields.media'))
                    ->helperText(fn (): string => __('creatives.help.media'))
                    ->collection('media')
                    ->disk(config('files.disk'))
                    ->visibility('private')
                    ->image()
                    ->acceptedFileTypes(FileTypeRules::INLINE_MIME_TYPES)
                    ->maxSize(config('files.max_upload_kb')),
            ]),
        ];
    }

    /**
     * @return list<mixed>
     */
    private function classificationFields(): array
    {
        return [
            Grid::make(['default' => 1, 'sm' => 2])->schema([
                ToggleButtons::make('owner')
                    ->label(fn (): string => __('creatives.fields.owner'))
                    ->options(fn (): array => collect(CreativeOwner::cases())->mapWithKeys(fn (CreativeOwner $owner): array => [$owner->value => $owner->label()])->all())
                    ->default(CreativeOwner::Competitor->value)
                    ->required()
                    ->inline(),
                Select::make('result')
                    ->label(fn (): string => __('creatives.fields.result'))
                    ->options(fn (): array => collect(CreativeResult::cases())->mapWithKeys(fn (CreativeResult $result): array => [$result->value => $result->label()])->all())
                    ->placeholder('—'),
                TextInput::make('hook')
                    ->label(fn (): string => __('creatives.fields.hook'))
                    ->datalist(fn (): array => (array) __('creatives.suggestions.hooks'))
                    ->maxLength(60),
                TextInput::make('angle')
                    ->label(fn (): string => __('creatives.fields.angle'))
                    ->datalist(fn (): array => (array) __('creatives.suggestions.angles'))
                    ->maxLength(60),
                TagsInput::make('tags')
                    ->label(fn (): string => __('creatives.fields.tags'))
                    ->columnSpanFull(),
            ]),
        ];
    }

    private function addAction(): CreateAction
    {
        return CreateAction::make('addCreative')
            ->label(fn (): string => __('creatives.actions.add'))
            ->modalHeading(fn (): string => __('creatives.actions.add'))
            ->modalDescription(fn (): string => __('creatives.help.add'))
            ->icon(Heroicon::OutlinedPlus)
            ->color('gray')
            ->model(Creative::class)
            ->visible(fn (): bool => $this->canUpdate())
            ->modalWidth('3xl')
            ->schema(fn (): array => [
                Section::make(fn (): string => __('creatives.sections.content'))->compact()->schema($this->contentFields()),
                Section::make(fn (): string => __('creatives.sections.classification'))->compact()->schema($this->classificationFields()),
            ])
            ->createAnother(false)
            ->using(fn (array $data): Creative => app(AddCreative::class)->handle($this->context(), $data))
            ->after(fn () => $this->refreshTabs())
            ->successNotificationTitle(fn (): string => __('creatives.notifications.added'));
    }

    private function toggleOwnerAction(): Action
    {
        return Action::make('toggleOwner')
            ->label(fn (Creative $record): string => $record->owner === CreativeOwner::Own ? __('creatives.actions.mark_competitor') : __('creatives.actions.mark_own'))
            ->icon(Heroicon::OutlinedArrowsRightLeft)
            ->visible(fn (Creative $record): bool => ! $record->isDiscarded() && (Auth::user()?->can('update', $record) ?? false))
            ->action(function (Creative $record): void {
                app(UpdateCreative::class)->handle($record, [
                    'owner' => $record->owner === CreativeOwner::Own ? CreativeOwner::Competitor->value : CreativeOwner::Own->value,
                    ...$this->currentClassification($record),
                ]);
            });
    }

    /**
     * @return array<string, mixed>
     */
    private function currentClassification(Creative $record): array
    {
        return ['hook' => $record->hook, 'angle' => $record->angle, 'tags' => $record->tags ?? [], 'result' => $record->result?->value];
    }

    private function classifyAction(): Action
    {
        return Action::make('classify')
            ->label(fn (): string => __('creatives.actions.classify'))
            ->icon(Heroicon::OutlinedTag)
            ->button()
            ->outlined()
            ->visible(fn (Creative $record): bool => ! $record->isDiscarded() && (Auth::user()?->can('update', $record) ?? false))
            ->modalHeading(fn (): string => __('creatives.actions.classify'))
            ->fillForm(fn (Creative $record): array => ['owner' => $record->owner->value, ...$this->currentClassification($record)])
            ->schema(fn (): array => $this->classificationFields())
            ->action(function (Creative $record, array $data): void {
                app(UpdateCreative::class)->handle($record, $data);

                Notification::make()->title(__('creatives.notifications.saved'))->success()->send();
            });
    }

    private function referenceAction(): Action
    {
        return Action::make('reference')
            ->label(fn (Creative $record): string => $record->is_reference ? __('creatives.actions.unmark_reference') : __('creatives.actions.mark_reference'))
            ->icon(Heroicon::OutlinedStar)
            ->visible(fn (Creative $record): bool => ! $record->isDiscarded() && (Auth::user()?->can('update', $record) ?? false))
            ->action(fn (Creative $record) => app(SetCreativeReference::class)->handle($record, ! $record->is_reference));
    }

    private function linkAction(): Action
    {
        return Action::make('linkContexts')
            ->label(fn (): string => __('creatives.actions.link'))
            ->icon(Heroicon::OutlinedLink)
            ->visible(fn (Creative $record): bool => ! $record->isDiscarded() && (Auth::user()?->can('update', $record) ?? false))
            ->modalHeading(fn (): string => __('creatives.actions.link'))
            ->modalDescription(fn (Creative $record): string => __('creatives.help.link', ['name' => $record->context->name]))
            ->fillForm(fn (Creative $record): array => ['contexts' => $record->linkedContexts->modelKeys()])
            ->schema(fn (Creative $record): array => [
                Select::make('contexts')
                    ->hiddenLabel()
                    ->multiple()
                    ->searchable()
                    ->options(fn (): array => collect(ContextTree::options())->except($record->context_id)->all()),
            ])
            ->action(function (Creative $record, array $data): void {
                app(LinkCreativeToContexts::class)->handle($record, $data['contexts'] ?? []);

                Notification::make()->title(__('creatives.notifications.linked'))->success()->send();
            });
    }

    private function editAction(): Action
    {
        return Action::make('editCreative')
            ->label(fn (): string => __('creatives.actions.edit'))
            ->icon(Heroicon::OutlinedPencilSquare)
            ->visible(fn (Creative $record): bool => $record->source === CreativeSource::Manual && ! $record->isDiscarded() && (Auth::user()?->can('update', $record) ?? false))
            ->modalHeading(fn (): string => __('creatives.actions.edit'))
            ->modalWidth('3xl')
            ->fillForm(fn (Creative $record): array => [
                ...$record->only(['advertiser', 'external_id', 'body', 'headline', 'cta', 'link', 'details_url', 'platforms', 'is_active', 'media_type']),
                'started_at' => $record->started_at?->toDateString(),
            ])
            ->schema(fn (): array => $this->contentFields())
            ->action(function (Creative $record, array $data, Action $action): void {
                app(UpdateCreative::class)->handle($record, ['owner' => $record->owner->value, ...$this->currentClassification($record), ...$data]);
                $action->getSchema()?->model($record)->saveRelationships();

                Notification::make()->title(__('creatives.notifications.saved'))->success()->send();
            });
    }

    private function discardAction(): Action
    {
        return Action::make('discard')
            ->label(fn (): string => __('creatives.actions.discard'))
            ->icon(Heroicon::OutlinedTrash)
            ->color('danger')
            ->visible(fn (Creative $record): bool => ! $record->isDiscarded() && (Auth::user()?->can('update', $record) ?? false))
            ->requiresConfirmation()
            ->modalHeading(fn (): string => __('creatives.actions.discard_heading'))
            ->modalDescription(fn (): string => __('creatives.actions.discard_description'))
            ->modalSubmitActionLabel(fn (): string => __('creatives.actions.discard'))
            ->schema([
                TextInput::make('reason')
                    ->label(fn (): string => __('creatives.fields.discard_reason'))
                    ->placeholder(fn (): string => __('creatives.placeholders.discard_reason'))
                    ->maxLength(255),
            ])
            ->action(function (Creative $record, array $data): void {
                app(DiscardCreative::class)->handle($record, $data['reason'] ?? null);
                $this->refreshTabs();

                Notification::make()->title(__('creatives.notifications.discarded'))->success()->send();
            });
    }

    private function restoreAction(): Action
    {
        return Action::make('restore')
            ->label(fn (): string => __('creatives.actions.restore'))
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->button()
            ->outlined()
            ->visible(fn (Creative $record): bool => $record->isDiscarded() && (Auth::user()?->can('update', $record) ?? false))
            ->action(function (Creative $record): void {
                app(DiscardCreative::class)->restore($record);
                $this->refreshTabs();

                Notification::make()->title(__('creatives.notifications.restored'))->success()->send();
            });
    }
}
