<?php

namespace App\Filament\Resources\Contexts\Pages;

use App\Actions\ResolveContext;
use App\Actions\SaveContextSegmentation;
use App\Enums\ContextEntryKind;
use App\Filament\Resources\Contexts\ContextResource;
use App\Livewire\ContextEntriesTable;
use App\Models\Context;
use App\Models\Creative;
use App\Support\ContextTree;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

/**
 * One context: the tree on the left; on the right its segmentation and
 * the data tabs, each listing own and inherited rows.
 */
class ViewContext extends Page
{
    use InteractsWithRecord;

    protected static string $resource = ContextResource::class;

    /**
     * @var array<string, mixed>|null
     */
    private ?array $resolvedCache = null;

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);

        abort_unless(Auth::user()?->can('view', $this->getRecord()), 403);
    }

    public function context(): Context
    {
        /** @var Context $context */
        $context = $this->getRecord();

        return $context;
    }

    /**
     * Re-render the counters when a data table changes.
     */
    #[On('context-entries-updated')]
    public function refreshResolved(): void
    {
        $this->resolvedCache = null;
    }

    /**
     * @return array<string, mixed>
     */
    public function resolved(): array
    {
        return $this->resolvedCache ??= app(ResolveContext::class)->forContext($this->context());
    }

    public function getTitle(): string|Htmlable
    {
        return $this->context()->name;
    }

    public function getSubheading(): string|Htmlable|null
    {
        $context = $this->context();
        $parts = [$context->type->label()];

        if ($context->parent !== null) {
            $parts[] = __('contexts.inherits_from', ['name' => $context->parent->name]);
        }

        $children = $context->children()->pluck('name');
        if ($children->isNotEmpty()) {
            $parts[] = __('contexts.children', ['names' => $children->implode(', ')]);
        }

        $usage = collect([
            ...$context->sites()->pluck('name')->map(fn (string $name): string => __('contexts.usage.site', ['name' => $name])),
            ...$context->pages()->get()->map(fn ($page): string => __('contexts.usage.page', ['path' => $page->publicPath()])),
        ]);
        if ($usage->isNotEmpty()) {
            $parts[] = __('contexts.used_in', ['list' => $usage->take(4)->implode(', ')]);
        }

        return implode(' · ', $parts);
    }

    /**
     * @return array<string, string>
     */
    public function getBreadcrumbs(): array
    {
        $breadcrumbs = [ContextResource::getUrl('index') => __('contexts.plural')];

        foreach ($this->context()->chain() as $node) {
            if ($node->is($this->context())) {
                $breadcrumbs[] = $node->name;
            } else {
                $breadcrumbs[ViewContext::getUrl(['record' => $node])] = $node->name;
            }
        }

        return $breadcrumbs;
    }

    protected function getHeaderActions(): array
    {
        $context = $this->context();

        return [
            Action::make('resolved')
                ->label(fn (): string => __('contexts.actions.resolved'))
                ->icon(Heroicon::OutlinedSparkles)
                ->color('gray')
                ->slideOver()
                ->modalWidth('2xl')
                ->modalHeading(fn (): string => __('contexts.resolved.heading', ['name' => $context->name]))
                ->modalDescription(fn (): string => __('contexts.resolved.description'))
                ->modalContent(fn () => view('filament.contexts.resolved', [
                    'resolved' => $this->resolved(),
                    'json' => json_encode(app(ResolveContext::class)->package($this->resolved()), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ]))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel(fn (): string => __('contexts.actions.close')),
            Action::make('creatives')
                ->label(fn (): string => __('contexts.actions.creatives'))
                ->icon(Heroicon::OutlinedMegaphone)
                ->color('gray')
                ->visible(fn (): bool => Auth::user()?->can('viewAny', Creative::class) ?? false)
                ->url(fn (): string => ManageContextCreatives::getUrl(['record' => $context])),
            ContextResource::editAction()->color('gray'),
            ContextResource::addChildAction(),
            ActionGroup::make([
                ContextResource::duplicateAction(),
                ContextResource::deleteAction(),
            ]),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'lg' => 4])->schema([
                View::make('filament.contexts.tree')
                    ->viewData(fn (): array => ['rows' => ContextTree::rows(), 'current' => $this->context()->id])
                    ->columnSpan(['lg' => 1]),
                Group::make([
                    Section::make(fn (): string => __('contexts.sections.segmentation'))
                        ->key('segmentation')
                        ->description(fn (): string => __('contexts.sections.segmentation_description'))
                        ->compact()
                        ->headerActions([$this->segmentationAction()])
                        ->schema([
                            Grid::make(['default' => 2, 'md' => 5])->schema($this->segmentationEntries()),
                        ]),
                    Tabs::make('data')
                        ->persistTabInQueryString('aba')
                        ->tabs($this->dataTabs()),
                ])->columnSpan(['lg' => 3]),
            ]),
        ]);
    }

    /**
     * @return list<TextEntry>
     */
    private function segmentationEntries(): array
    {
        return array_map(fn (string $field): TextEntry => TextEntry::make('segmentation_'.$field)
            ->label(fn (): string => __('contexts.fields.segmentation.'.$field))
            ->state(fn (): ?string => $this->segmentationLabel($field))
            ->placeholder('—')
            ->badge()
            ->color(fn (): string => $this->segmentationOrigin($field)?->is($this->context()) ?? true ? 'primary' : 'gray')
            ->hint(fn (): ?string => ($origin = $this->segmentationOrigin($field)) !== null && ! $origin->is($this->context()) ? __('contexts.inherited_short', ['name' => $origin->name]) : null),
            Context::SEGMENTATION);
    }

    private function segmentationLabel(string $field): ?string
    {
        $value = $this->resolved()['segmentation'][$field] ?? null;

        return match (true) {
            blank($value) => null,
            $field === 'platforms' => collect($value)->map(fn (string $platform): string => __('contexts.platforms.'.$platform))->implode(', '),
            $field === 'ticket' => __('contexts.tickets.'.$value),
            $field === 'awareness' => __('contexts.awareness.'.$value),
            default => (string) $value,
        };
    }

    /**
     * Context in the chain that gives the effective value of a field.
     */
    private function segmentationOrigin(string $field): ?Context
    {
        return $this->context()->chain()->reverse()->first(fn (Context $node): bool => filled($node->{$field}));
    }

    private function segmentationAction(): Action
    {
        $context = $this->context();

        return Action::make('editSegmentation')
            ->label(fn (): string => __('contexts.actions.edit'))
            ->link()
            ->authorize(fn (): bool => Auth::user()?->can('update', $context) ?? false)
            ->modalHeading(fn (): string => __('contexts.sections.segmentation'))
            ->modalDescription(fn (): string => __('contexts.help.segmentation'))
            ->modalWidth('2xl')
            ->fillForm(fn (): array => $context->only(Context::SEGMENTATION))
            ->schema([
                Grid::make(['default' => 1, 'sm' => 2])->schema([
                    TextInput::make('niche')
                        ->label(fn (): string => __('contexts.fields.segmentation.niche'))
                        ->placeholder(fn (): string => __('contexts.placeholders.niche'))
                        ->maxLength(120),
                    Select::make('ticket')
                        ->label(fn (): string => __('contexts.fields.segmentation.ticket'))
                        ->options(fn (): array => collect(Context::TICKETS)->mapWithKeys(fn (string $ticket): array => [$ticket => __('contexts.tickets.'.$ticket)])->all())
                        ->placeholder(fn (): string => __('contexts.placeholders.inherit')),
                    TextInput::make('country')
                        ->label(fn (): string => __('contexts.fields.segmentation.country'))
                        ->placeholder('BR')
                        ->length(2)
                        ->alpha(),
                    Select::make('awareness')
                        ->label(fn (): string => __('contexts.fields.segmentation.awareness'))
                        ->options(fn (): array => collect(Context::AWARENESS)->mapWithKeys(fn (string $level): array => [$level => __('contexts.awareness.'.$level)])->all())
                        ->placeholder(fn (): string => __('contexts.placeholders.inherit')),
                    CheckboxList::make('platforms')
                        ->label(fn (): string => __('contexts.fields.segmentation.platforms'))
                        ->options(fn (): array => collect(Context::PLATFORMS)->mapWithKeys(fn (string $platform): array => [$platform => __('contexts.platforms.'.$platform)])->all())
                        ->columns(3)
                        ->columnSpanFull(),
                ]),
            ])
            ->action(function (array $data) use ($context): void {
                app(SaveContextSegmentation::class)->handle($context, $data);
                $this->resolvedCache = null;

                Notification::make()->title(__('contexts.notifications.saved'))->success()->send();
            });
    }

    /**
     * @return list<Tab>
     */
    private function dataTabs(): array
    {
        $context = $this->context();
        $tabs = array_map(fn (ContextEntryKind $kind): Tab => Tab::make($kind->label())
            ->key($kind->value)
            ->badge(fn (): ?int => count($this->resolved()['entries'][$kind->value] ?? []) ?: null)
            ->schema([
                Livewire::make(ContextEntriesTable::class, ['contextId' => $context->id, 'kind' => $kind->value])
                    ->key("context-{$context->id}-{$kind->value}"),
            ]), ContextEntryKind::cases());

        if (Auth::user()?->can('viewAny', Creative::class)) {
            $tabs[] = Tab::make(__('contexts.tabs.creatives'))
                ->key('creatives')
                ->badge(fn (): ?int => Creative::query()->inContext($context)->catalogued()->count() ?: null)
                ->schema([
                    View::make('filament.contexts.creatives-summary')->viewData(fn (): array => [
                        'creatives' => Creative::query()->inContext($context)->catalogued()->latest('started_at')->limit(5)->get(),
                        'url' => ManageContextCreatives::getUrl(['record' => $context]),
                    ]),
                ]);
        }

        return $tabs;
    }
}
