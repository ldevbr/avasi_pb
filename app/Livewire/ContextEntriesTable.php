<?php

namespace App\Livewire;

use App\Actions\DeleteContextEntry;
use App\Actions\SaveContextEntry;
use App\Actions\SetEntryHidden;
use App\Enums\ContextEntryKind;
use App\Filament\Forms\AttachmentUpload;
use App\Filament\Resources\Contexts\Pages\ViewContext;
use App\Models\Context;
use App\Models\ContextEntry;
use App\Models\ContextExclusion;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * One data tab of a context: its own rows and the inherited ones, with
 * where each comes from. Inherited rows can be hidden here; only own rows
 * are edited here.
 */
class ContextEntriesTable extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions, InteractsWithSchemas, InteractsWithTable;

    #[Locked]
    public int $contextId;

    #[Locked]
    public string $kind;

    private ?Context $contextCache = null;

    /**
     * @var array{hiddenHere: list<int>, hiddenAbove: list<int>, replacedBy: array<int, string>}|null
     */
    private ?array $stateCache = null;

    public function mount(int $contextId, string $kind): void
    {
        $this->contextId = $contextId;
        $this->kind = ContextEntryKind::from($kind)->value;

        abort_unless(Auth::user()?->can('view', $this->context()), 403);
    }

    public function context(): Context
    {
        return $this->contextCache ??= Context::query()->findOrFail($this->contextId);
    }

    public function kindEnum(): ContextEntryKind
    {
        return ContextEntryKind::from($this->kind);
    }

    /**
     * Hidden and replaced inherited rows, from the context's point of view.
     *
     * @return array{hiddenHere: list<int>, hiddenAbove: list<int>, replacedBy: array<int, string>}
     */
    private function state(): array
    {
        if ($this->stateCache !== null) {
            return $this->stateCache;
        }

        $chain = $this->context()->chain();
        $ids = $chain->modelKeys();
        $exclusions = ContextExclusion::query()->whereIn('context_id', $ids)->get(['context_id', 'context_entry_id']);
        $replacedBy = [];

        if ($this->kindEnum()->isKeyed()) {
            $depth = array_flip($ids);
            $entries = ContextEntry::query()->whereIn('context_id', $ids)->where('kind', $this->kind)->whereNotIn('id', $exclusions->pluck('context_entry_id'))->with('context')->get();

            foreach ($entries as $entry) {
                $deeper = $entries->first(fn (ContextEntry $other): bool => $other->overrideKey() === $entry->overrideKey() && $depth[$other->context_id] > $depth[$entry->context_id]);

                if ($deeper !== null) {
                    $replacedBy[$entry->id] = $deeper->context->name;
                }
            }
        }

        return $this->stateCache = [
            'hiddenHere' => $exclusions->where('context_id', $this->contextId)->pluck('context_entry_id')->all(),
            'hiddenAbove' => $exclusions->where('context_id', '!=', $this->contextId)->pluck('context_entry_id')->all(),
            'replacedBy' => $replacedBy,
        ];
    }

    private function isOwn(ContextEntry $entry): bool
    {
        return $entry->context_id === $this->contextId;
    }

    private function changed(): void
    {
        $this->stateCache = null;
        $this->dispatch('context-entries-updated');
    }

    public function table(Table $table): Table
    {
        $kind = $this->kindEnum();
        $ids = $this->context()->chain()->modelKeys();
        $cases = collect($ids)->map(fn (int $id, int $position): string => "WHEN {$id} THEN {$position}")->implode(' ');

        return $table
            ->query(fn () => ContextEntry::query()
                ->whereIn('context_id', $ids)
                ->where('kind', $kind)
                ->whereNotIn('id', $this->state()['hiddenAbove'])
                ->with(['context', 'media'])
                ->orderByRaw("CASE context_id {$cases} END")
                ->orderBy('position')
                ->orderBy('id'))
            ->heading($kind->label())
            ->columns([...$this->fieldColumns($kind), $this->originColumn()])
            ->recordClasses(fn (ContextEntry $record): ?string => in_array($record->id, $this->state()['hiddenHere'], true) || isset($this->state()['replacedBy'][$record->id]) ? 'opacity-50' : null)
            ->headerActions([$this->createAction()])
            ->recordActions([
                $this->editAction(),
                $this->deleteAction(),
                $this->hideAction(),
                $this->showAction(),
                $this->originAction(),
            ])
            ->paginated(false)
            ->emptyStateHeading(fn (): string => __('contexts.entries.empty', ['kind' => mb_strtolower($kind->label())]))
            ->emptyStateDescription(fn (): string => __('contexts.entries.empty_description'));
    }

    /**
     * @return list<TextColumn>
     */
    private function fieldColumns(ContextEntryKind $kind): array
    {
        $columns = [];
        $title = $kind->titleField();

        foreach ($kind->fields() as $field => $definition) {
            if ($kind === ContextEntryKind::Competitor && $field === 'website') {
                continue;
            }

            $column = TextColumn::make('data.'.$field)
                ->label(fn (): string => $kind->fieldLabel($field))
                ->wrap()
                ->placeholder('—');

            if ($field === $title) {
                $column->weight('medium');

                if ($kind === ContextEntryKind::Competitor) {
                    $column->description(fn (ContextEntry $record): ?string => $record->value('website'));
                }
            }

            if ($definition['long']) {
                $column->lineClamp(3);
            }

            $columns[] = $column;
        }

        if ($kind === ContextEntryKind::Note) {
            $columns[] = TextColumn::make('attachments')
                ->label(fn (): string => __('files.fields.attachments'))
                ->state(fn (ContextEntry $record): ?HtmlString => $record->getMedia('attachments')->isEmpty() ? null : new HtmlString($record->getMedia('attachments')->map(
                    fn ($media): string => '<a class="text-primary-600 hover:underline dark:text-primary-400" target="_blank" href="'.e(route('media.open', ['media' => $media])).'">'.e($media->name).'</a>'
                )->implode('<br>')))
                ->placeholder('—');
        }

        return $columns;
    }

    private function originColumn(): TextColumn
    {
        return TextColumn::make('origin')
            ->label(fn (): string => __('contexts.entries.origin'))
            ->state(function (ContextEntry $record): string {
                if ($this->isOwn($record)) {
                    return __('contexts.entries.own');
                }

                if (in_array($record->id, $this->state()['hiddenHere'], true)) {
                    return __('contexts.entries.hidden_here', ['name' => $record->context->name]);
                }

                if (isset($this->state()['replacedBy'][$record->id])) {
                    return __('contexts.entries.replaced', ['name' => $this->state()['replacedBy'][$record->id]]);
                }

                return __('contexts.inherited_short', ['name' => $record->context->name]);
            })
            ->badge()
            ->color(fn (ContextEntry $record): string => $this->isOwn($record) ? 'primary' : 'gray');
    }

    /**
     * @return list<mixed>
     */
    private function formFields(): array
    {
        $kind = $this->kindEnum();
        $fields = [];

        foreach ($kind->fields() as $field => $definition) {
            $input = $definition['long'] ? Textarea::make('data.'.$field)->rows(3)->autosize() : TextInput::make('data.'.$field);
            $input->label(fn (): string => $kind->fieldLabel($field))
                ->required($definition['required'])
                ->maxLength($definition['max']);

            if ($field === 'label' && $kind->isKeyed()) {
                $input->datalist(fn (): array => (array) __('contexts.suggestions.'.$kind->value))
                    ->helperText(fn (): string => __('contexts.help.keyed'));
            }

            $fields[] = $input->columnSpanFull();
        }

        if ($kind === ContextEntryKind::Note) {
            $fields[] = AttachmentUpload::make()->columnSpanFull();
        }

        return $fields;
    }

    private function canUpdateContext(): bool
    {
        return Auth::user()?->can('update', $this->context()) ?? false;
    }

    private function createAction(): CreateAction
    {
        return CreateAction::make()
            ->label(fn (): string => __('contexts.actions.add_entry', ['item' => $this->kindEnum()->singular()]))
            ->modalHeading(fn (): string => __('contexts.actions.add_entry', ['item' => $this->kindEnum()->singular()]))
            ->icon(Heroicon::OutlinedPlus)
            ->model(ContextEntry::class)
            ->visible(fn (): bool => $this->canUpdateContext())
            ->schema(fn (): array => $this->formFields())
            ->createAnother(false)
            ->using(fn (array $data): ContextEntry => app(SaveContextEntry::class)->handle($this->context(), $this->kindEnum(), $data['data'] ?? []))
            ->successNotificationTitle(fn (): string => __('contexts.notifications.entry_saved'))
            ->after(fn () => $this->changed());
    }

    private function editAction(): EditAction
    {
        return EditAction::make()
            ->iconButton()
            ->visible(fn (ContextEntry $record): bool => $this->isOwn($record) && $this->canUpdateContext())
            ->schema(fn (): array => $this->formFields())
            ->using(fn (ContextEntry $record, array $data): ContextEntry => app(SaveContextEntry::class)->handle($this->context(), $this->kindEnum(), $data['data'] ?? [], $record))
            ->successNotificationTitle(fn (): string => __('contexts.notifications.entry_saved'))
            ->after(fn () => $this->changed());
    }

    private function deleteAction(): DeleteAction
    {
        return DeleteAction::make()
            ->iconButton()
            ->visible(fn (ContextEntry $record): bool => $this->isOwn($record) && $this->canUpdateContext())
            ->modalDescription(fn (): string => __('contexts.entries.delete_description'))
            ->using(function (ContextEntry $record): bool {
                app(DeleteContextEntry::class)->handle($record);

                return true;
            })
            ->successNotificationTitle(fn (): string => __('contexts.notifications.entry_deleted'))
            ->after(fn () => $this->changed());
    }

    private function hideAction(): Action
    {
        return Action::make('hide')
            ->label(fn (): string => __('contexts.actions.hide'))
            ->icon(Heroicon::OutlinedEyeSlash)
            ->color('gray')
            ->size('sm')
            ->visible(fn (ContextEntry $record): bool => ! $this->isOwn($record) && ! in_array($record->id, $this->state()['hiddenHere'], true) && $this->canUpdateContext())
            ->action(function (ContextEntry $record): void {
                app(SetEntryHidden::class)->handle($this->context(), $record, true);
                $this->changed();
            });
    }

    private function showAction(): Action
    {
        return Action::make('show')
            ->label(fn (): string => __('contexts.actions.show'))
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->size('sm')
            ->visible(fn (ContextEntry $record): bool => in_array($record->id, $this->state()['hiddenHere'], true) && $this->canUpdateContext())
            ->action(function (ContextEntry $record): void {
                app(SetEntryHidden::class)->handle($this->context(), $record, false);
                $this->changed();
            });
    }

    private function originAction(): Action
    {
        return Action::make('origin')
            ->label(fn (): string => __('contexts.actions.open_origin'))
            ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
            ->iconButton()
            ->color('gray')
            ->tooltip(fn (ContextEntry $record): string => __('contexts.actions.open_in', ['name' => $record->context->name]))
            ->visible(fn (ContextEntry $record): bool => ! $this->isOwn($record))
            ->url(fn (ContextEntry $record): string => ViewContext::getUrl(['record' => $record->context_id, 'aba' => $this->kind]));
    }

    public function render(): View
    {
        return view('filament.livewire.context-entries-table');
    }
}
