<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Actions\CreateVariant;
use App\Actions\DeleteVariant;
use App\Actions\PromoteVariant;
use App\Actions\SaveDelivery;
use App\Actions\SplitWeightsEvenly;
use App\Actions\UpdateVariant;
use App\Enums\PageDeliveryMode;
use App\Enums\PageVariantStatus;
use App\Filament\Forms\DeliveryAssignmentFields;
use App\Filament\Pages\PageEditor;
use App\Filament\Resources\Contexts\ContextResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Sites\Pages\ManageSitePages;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Page;
use App\Models\PageVariant;
use App\PageBuilder\FormSchema;
use App\PageBuilder\VariantChooser;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Illuminate\Validation\ValidationException;

/**
 * "Variants and delivery" of a page: how visitors get a variant (single,
 * A/B by weight, rules + A/B), the variants with their weights and 30-day
 * results, and the ordered delivery rules.
 *
 * @property-read Schema $deliveryForm
 */
class ManagePageVariants extends ManageRelatedRecords
{
    protected static string $resource = PageResource::class;

    protected static string $relationship = 'variants';

    /**
     * Days of results shown per variant.
     */
    private const int RESULT_DAYS = 30;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $delivery = [];

    public function mount(int|string $record): void
    {
        parent::mount($record);

        abort_unless(Auth::user()?->can('update', $this->page()), 403);

        $this->deliveryForm->fill([
            'mode' => $this->page()->delivery_mode->value,
            'sticky_days' => (string) $this->page()->sticky_days,
            'rules' => array_values($this->page()->delivery_rules ?? []),
        ]);
    }

    public function page(): Page
    {
        /** @var Page $page */
        $page = $this->getOwnerRecord();

        return $page;
    }

    public function getTitle(): string|Htmlable
    {
        return __('variants.title', ['path' => $this->page()->publicPath()]);
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('variants.subheading');
    }

    /**
     * @return array<string, string>
     */
    public function getBreadcrumbs(): array
    {
        $site = $this->page()->site;

        return [
            SiteResource::getUrl('index') => __('sites.resource.plural'),
            ManageSitePages::getUrl(['record' => $site]) => $site->name,
            $this->page()->publicPath(),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(fn (): string => __('variants.sections.delivery'))->schema([EmbeddedSchema::make('deliveryForm')]),
            Section::make(fn (): string => __('variants.sections.variants'))->schema([EmbeddedTable::make()]),
            Section::make(fn (): string => __('variants.sections.rules'))
                ->description(fn (): string => __('variants.sections.rules_description'))
                ->visible(fn (): bool => ($this->delivery['mode'] ?? null) === PageDeliveryMode::RulesAb->value)
                ->schema([EmbeddedSchema::make('rulesForm')]),
        ]);
    }

    public function deliveryForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('delivery')
            ->components([
                Radio::make('mode')
                    ->hiddenLabel()
                    ->options(fn (): array => collect(PageDeliveryMode::cases())->mapWithKeys(fn (PageDeliveryMode $mode): array => [$mode->value => $mode->label()])->all())
                    ->descriptions(fn (): array => collect(PageDeliveryMode::cases())->mapWithKeys(fn (PageDeliveryMode $mode): array => [$mode->value => __('variants.mode_descriptions.'.$mode->value)])->all())
                    ->inline()
                    ->live(),
                Select::make('sticky_days')
                    ->label(fn (): string => __('variants.fields.sticky_days'))
                    ->options(fn (): array => collect(SaveDelivery::STICKY_DAYS)->mapWithKeys(fn (int $days): array => [(string) $days => trans_choice('variants.days', $days, ['count' => $days])])->all())
                    ->selectablePlaceholder(false)
                    ->visible(fn (Get $get): bool => $get('mode') !== PageDeliveryMode::Single->value),
            ]);
    }

    public function rulesForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('delivery')
            ->components([
                Repeater::make('rules')
                    ->hiddenLabel()
                    ->schema([
                        Grid::make(['default' => 2])->schema([
                            ToggleButtons::make('match')
                                ->label(fn (): string => __('forms.fields.match'))
                                ->options(fn (): array => ['all' => __('forms.match.all'), 'any' => __('forms.match.any')])
                                ->default('all')
                                ->inline()
                                ->grouped(),
                            Select::make('variant_id')
                                ->label(fn (): string => __('variants.fields.deliver'))
                                ->options(fn (): array => $this->page()->variants()->get()->mapWithKeys(fn (PageVariant $variant): array => [$variant->id => $variant->label()])->all())
                                ->required(),
                        ]),
                        Repeater::make('conditions')
                            ->label(fn (): string => __('forms.fields.if'))
                            ->schema([
                                Grid::make(['default' => 3])->schema([
                                    Select::make('source')
                                        ->hiddenLabel()
                                        ->options(fn (): array => collect(VariantChooser::SOURCES)->mapWithKeys(fn (string $source): array => [$source => __('variants.sources.'.$source)])->all())
                                        ->required(),
                                    Select::make('operator')
                                        ->hiddenLabel()
                                        ->options(fn (): array => collect(FormSchema::OPERATORS)->mapWithKeys(fn (string $operator): array => [$operator => __("forms.operators.{$operator}")])->all())
                                        ->default('equals')
                                        ->selectablePlaceholder(false)
                                        ->live(),
                                    TextInput::make('value')
                                        ->hiddenLabel()
                                        ->placeholder(fn (): string => __('variants.placeholders.value'))
                                        ->maxLength(120)
                                        ->hidden(fn (Get $get): bool => in_array($get('operator'), ['empty', 'not_empty'], true)),
                                ]),
                            ])
                            ->reorderable(false)
                            ->addActionLabel(fn (): string => __('forms.actions.add_condition'))
                            ->defaultItems(1)
                            ->minItems(1),
                    ])
                    ->reorderableWithDragAndDrop(false)
                    ->reorderableWithButtons()
                    ->itemLabel(fn (): string => __('forms.rule_label'))
                    ->addActionLabel(fn (): string => __('forms.actions.add_rule'))
                    ->defaultItems(0),
            ]);
    }

    public function table(Table $table): Table
    {
        $since = now()->subDays(self::RESULT_DAYS - 1)->toDateString();

        return $table
            ->recordTitleAttribute('key')
            ->paginated(false)
            ->modifyQueryUsing(fn (Builder $query): Builder => $query
                ->with('publishedVersion')
                ->withSum(['stats as visits' => fn (Builder $stats) => $stats->where('date', '>=', $since)], 'visits')
                ->withSum(['stats as conversions' => fn (Builder $stats) => $stats->where('date', '>=', $since)], 'conversions'))
            ->columns([
                TextColumn::make('key')
                    ->label(fn (): string => __('variants.fields.variant'))
                    ->formatStateUsing(fn (PageVariant $record): string => $record->label())
                    ->description(fn (PageVariant $record): string => $record->status === PageVariantStatus::RuleOnly ? __('variants.rule_only_hint') : __('variants.created_at', ['date' => $record->created_at->translatedFormat('d M')]))
                    ->weight('semibold'),
                TextInputColumn::make('weight')
                    ->label(fn (): string => __('variants.fields.weight'))
                    ->type('number')
                    ->rules(['required', 'integer', 'min:0', 'max:100'])
                    ->suffix('%')
                    ->disabled(fn (PageVariant $record): bool => $record->status !== PageVariantStatus::Active)
                    ->updateStateUsing(function (PageVariant $record, mixed $state): mixed {
                        app(UpdateVariant::class)->handle($record, ['weight' => $state]);

                        return $state;
                    }),
                TextColumn::make('visits')->label(fn (): string => __('variants.fields.visits'))->numeric()->default(0),
                TextColumn::make('conversions')->label(fn (): string => __('variants.fields.conversions'))->numeric()->default(0),
                TextColumn::make('rate')
                    ->label(fn (): string => __('variants.fields.rate'))
                    ->state(fn (PageVariant $record): string => (int) $record->visits > 0 ? Number::percentage(100 * (int) $record->conversions / (int) $record->visits, 1) : '—')
                    ->weight('semibold'),
                TextColumn::make('state')
                    ->label(fn (): string => __('variants.fields.status'))
                    ->state(fn (PageVariant $record): string => match (true) {
                        $record->status === PageVariantStatus::Paused => 'paused',
                        $record->publishedVersion === null => 'unpublished',
                        $record->status === PageVariantStatus::RuleOnly => 'rule_only',
                        default => 'live',
                    })
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __('variants.states.'.$state))
                    ->color(fn (string $state): string => ['live' => 'success', 'rule_only' => 'info', 'paused' => 'gray', 'unpublished' => 'warning'][$state]),
            ])
            ->headerActions([
                Action::make('splitEvenly')
                    ->label(fn (): string => __('variants.actions.split'))
                    ->color('gray')
                    ->action(function (): void {
                        app(SplitWeightsEvenly::class)->handle($this->page());

                        Notification::make()->title(__('variants.notifications.split'))->success()->send();
                    }),
                ActionGroup::make([
                    Action::make('newFromCopy')
                        ->label(fn (): string => __('variants.actions.new_copy'))
                        ->schema([
                            Select::make('source')
                                ->label(fn (): string => __('variants.fields.copy_from'))
                                ->options(fn (): array => $this->page()->variants()->get()->mapWithKeys(fn (PageVariant $variant): array => [$variant->id => $variant->label()])->all())
                                ->required(),
                            TextInput::make('name')->label(fn (): string => __('variants.fields.name'))->maxLength(80),
                        ])
                        ->action(fn (array $data) => $this->createVariant($this->page()->variants()->find($data['source']), $data['name'] ?? null)),
                    Action::make('newBlank')
                        ->label(fn (): string => __('variants.actions.new_blank'))
                        ->schema([TextInput::make('name')->label(fn (): string => __('variants.fields.name'))->maxLength(80)])
                        ->action(fn (array $data) => $this->createVariant(null, $data['name'] ?? null)),
                ])
                    ->label(fn (): string => __('variants.actions.new'))
                    ->icon(Heroicon::OutlinedPlus)
                    ->button(),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label(fn (): string => __('pages.actions.edit'))
                    ->button()
                    ->outlined()
                    ->url(fn (PageVariant $record): string => PageEditor::getUrl(['record' => $this->page(), 'variant' => $record->id])),
                Action::make('duplicate')
                    ->label(fn (): string => __('variants.actions.duplicate'))
                    ->button()
                    ->outlined()
                    ->action(fn (PageVariant $record) => $this->createVariant($record, null)),
                Action::make('toggle')
                    ->label(fn (PageVariant $record): string => $record->status === PageVariantStatus::Paused ? __('variants.actions.resume') : __('variants.actions.pause'))
                    ->button()
                    ->outlined()
                    ->action(fn (PageVariant $record) => app(UpdateVariant::class)->handle($record, [
                        'status' => $record->status === PageVariantStatus::Paused ? PageVariantStatus::Active : PageVariantStatus::Paused,
                    ])),
                ActionGroup::make([
                    ContextResource::linkContextsAction(),
                    Action::make('promote')
                        ->label(fn (): string => __('variants.actions.promote'))
                        ->icon(Heroicon::OutlinedTrophy)
                        ->requiresConfirmation()
                        ->modalDescription(fn (): string => __('variants.actions.promote_description'))
                        ->action(function (PageVariant $record): void {
                            app(PromoteVariant::class)->handle($record);

                            Notification::make()->title(__('variants.notifications.promoted'))->success()->send();
                        }),
                    Action::make('rename')
                        ->label(fn (): string => __('variants.actions.rename'))
                        ->icon(Heroicon::OutlinedPencil)
                        ->fillForm(fn (PageVariant $record): array => ['name' => $record->name])
                        ->schema([TextInput::make('name')->label(fn (): string => __('variants.fields.name'))->maxLength(80)])
                        ->action(fn (array $data, PageVariant $record) => app(UpdateVariant::class)->handle($record, ['name' => $data['name'] ?? null])),
                    Action::make('ruleOnly')
                        ->label(fn (PageVariant $record): string => $record->status === PageVariantStatus::RuleOnly ? __('variants.actions.back_to_ab') : __('variants.actions.rule_only'))
                        ->icon(Heroicon::OutlinedFunnel)
                        ->action(fn (PageVariant $record) => app(UpdateVariant::class)->handle($record, [
                            'status' => $record->status === PageVariantStatus::RuleOnly ? PageVariantStatus::Active : PageVariantStatus::RuleOnly,
                            'weight' => 0,
                        ])),
                    Action::make('delete')
                        ->label(fn (): string => __('variants.actions.delete'))
                        ->icon(Heroicon::OutlinedTrash)
                        ->color('danger')
                        ->visible(fn (): bool => $this->page()->variants()->count() > 1)
                        ->requiresConfirmation()
                        ->modalDescription(fn (): string => __('variants.actions.delete_description'))
                        ->action(function (PageVariant $record): void {
                            app(DeleteVariant::class)->handle($record);
                            $this->refillRules();

                            Notification::make()->title(__('variants.notifications.deleted'))->success()->send();
                        }),
                ]),
            ]);
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            DeliveryAssignmentFields::pageAction(fn (): Page => $this->page()),
            Action::make('testUrl')
                ->label(fn (): string => __('variants.actions.test_url'))
                ->color('gray')
                ->schema([
                    TextInput::make('url')->label(fn (): string => __('variants.fields.test_url'))->placeholder('https://…/oferta?utm_source=meta')->required(),
                    Select::make('device')
                        ->label(fn (): string => __('variants.sources.device'))
                        ->options(fn (): array => ['desktop' => __('editor.device.desktop'), 'mobile' => __('editor.device.mobile')])
                        ->default('desktop')
                        ->selectablePlaceholder(false),
                ])
                ->action(function (array $data): void {
                    parse_str((string) parse_url($data['url'], PHP_URL_QUERY), $query);
                    $context = ['device' => $data['device'], 'referrer' => ''];

                    foreach (FormSchema::UTM_PARAMETERS as $utm) {
                        $context[$utm] = (string) ($query[$utm] ?? '');
                    }

                    $match = collect(array_values($this->delivery['rules'] ?? []))->search(fn (array $rule): bool => VariantChooser::matches($rule, $context));
                    $variant = $match === false ? null : $this->page()->variants()->find($this->delivery['rules'][array_keys($this->delivery['rules'])[$match]]['variant_id'] ?? null);

                    Notification::make()
                        ->title($variant !== null
                            ? __('variants.notifications.test_rule', ['rule' => $match + 1, 'variant' => $variant->label()])
                            : __('variants.notifications.test_ab'))
                        ->info()
                        ->send();
                }),
            Action::make('openEditor')
                ->label(fn (): string => __('variants.actions.open_editor'))
                ->color('gray')
                ->url(fn (): string => PageEditor::getUrl(['record' => $this->page()])),
            Action::make('saveDelivery')
                ->label(fn (): string => __('variants.actions.save'))
                ->action(function (): void {
                    $state = $this->deliveryForm->getState();

                    try {
                        app(SaveDelivery::class)->handle(
                            $this->page(),
                            PageDeliveryMode::from($state['mode']),
                            (int) ($state['sticky_days'] ?? $this->page()->sticky_days),
                            array_values($this->delivery['rules'] ?? []),
                        );
                    } catch (ValidationException $exception) {
                        Notification::make()->title($exception->validator->errors()->first())->danger()->send();

                        return;
                    }

                    Notification::make()->title(__('variants.notifications.saved'))->success()->send();
                }),
        ];
    }

    private function createVariant(?PageVariant $source, ?string $name): void
    {
        app(CreateVariant::class)->handle($this->page(), $source, $name, Auth::user());

        Notification::make()->title(__('variants.notifications.created'))->body(__('variants.notifications.created_body'))->success()->send();
    }

    private function refillRules(): void
    {
        $this->delivery['rules'] = array_values($this->page()->refresh()->delivery_rules ?? []);
    }
}
