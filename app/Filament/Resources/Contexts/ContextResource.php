<?php

namespace App\Filament\Resources\Contexts;

use App\Actions\CreateContext;
use App\Actions\DeleteContext;
use App\Actions\DuplicateContext;
use App\Actions\LinkContexts;
use App\Actions\UpdateContext;
use App\Enums\ContextType;
use App\Filament\Resources\Contexts\Pages\ListContexts;
use App\Filament\Resources\Contexts\Pages\ManageContextCreatives;
use App\Filament\Resources\Contexts\Pages\ViewContext;
use App\Filament\Resources\Contexts\Schemas\ContextForm;
use App\Filament\Resources\Contexts\Tables\ContextsTable;
use App\Models\Context;
use App\Support\ContextTree;
use App\Support\CurrentAccount;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * The account's knowledge tree: company → product → offer, with tabled
 * data that children inherit and sites, pages, variants and forms combine.
 */
class ContextResource extends Resource
{
    protected static ?string $model = Context::class;

    protected static ?string $slug = 'contextos';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquare3Stack3d;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canAccess(): bool
    {
        return app(CurrentAccount::class)->get() !== null && parent::canAccess();
    }

    public static function getModelLabel(): string
    {
        return __('contexts.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('contexts.plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('contexts.navigation');
    }

    public static function table(Table $table): Table
    {
        return ContextsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContexts::route('/'),
            'view' => ViewContext::route('/{record}'),
            'creatives' => ManageContextCreatives::route('/{record}/criativos'),
        ];
    }

    /**
     * "New context" at the root (or under the chosen parent).
     */
    public static function createAction(): Action
    {
        return Action::make('createContext')
            ->label(fn (): string => __('contexts.actions.create'))
            ->icon(Heroicon::OutlinedPlus)
            ->authorize('create', Context::class)
            ->modalHeading(fn (): string => __('contexts.actions.create'))
            ->modalSubmitActionLabel(fn (): string => __('contexts.actions.create_submit'))
            ->modalWidth('lg')
            ->schema(fn (): array => ContextForm::fields())
            ->action(function (array $data): void {
                $parent = filled($data['parent_id'] ?? null) ? Context::query()->findOrFail($data['parent_id']) : null;
                $context = app(CreateContext::class)->handle($data['name'], ContextType::from($data['type']), $parent);

                Notification::make()->title(__('contexts.notifications.created'))->success()->send();
                redirect(ViewContext::getUrl(['record' => $context]));
            });
    }

    /**
     * "+ Child" of a context.
     */
    public static function addChildAction(): Action
    {
        return Action::make('addChild')
            ->label(fn (): string => __('contexts.actions.add_child'))
            ->icon(Heroicon::OutlinedPlus)
            ->authorize('create', Context::class)
            ->modalHeading(fn (Context $record): string => __('contexts.actions.add_child_heading', ['name' => $record->name]))
            ->modalSubmitActionLabel(fn (): string => __('contexts.actions.create_submit'))
            ->modalWidth('lg')
            ->fillForm(fn (Context $record): array => ['type' => $record->type->suggestedChild()->value])
            ->schema(fn (): array => ContextForm::fields(withParent: false))
            ->action(function (Context $record, array $data): void {
                $child = app(CreateContext::class)->handle($data['name'], ContextType::from($data['type']), $record);

                Notification::make()->title(__('contexts.notifications.created'))->success()->send();
                redirect(ViewContext::getUrl(['record' => $child]));
            });
    }

    /**
     * Rename, change type or move under another parent.
     */
    public static function editAction(): Action
    {
        return Action::make('editContext')
            ->label(fn (): string => __('contexts.actions.edit'))
            ->icon(Heroicon::OutlinedPencilSquare)
            ->authorize('update')
            ->modalHeading(fn (): string => __('contexts.actions.edit'))
            ->modalWidth('lg')
            ->fillForm(fn (Context $record): array => ['name' => $record->name, 'type' => $record->type->value, 'parent_id' => $record->parent_id])
            ->schema(fn (Context $record): array => ContextForm::fields($record))
            ->action(function (Context $record, array $data): void {
                app(UpdateContext::class)->handle($record, $data['name'], ContextType::from($data['type']), filled($data['parent_id'] ?? null) ? (int) $data['parent_id'] : null);

                Notification::make()->title(__('contexts.notifications.saved'))->success()->send();
            });
    }

    public static function duplicateAction(): Action
    {
        return Action::make('duplicateContext')
            ->label(fn (): string => __('contexts.actions.duplicate'))
            ->icon(Heroicon::OutlinedDocumentDuplicate)
            ->authorize('create', Context::class)
            ->requiresConfirmation()
            ->modalHeading(fn (): string => __('contexts.actions.duplicate'))
            ->modalDescription(fn (): string => __('contexts.actions.duplicate_description'))
            ->action(function (Context $record): void {
                $copy = app(DuplicateContext::class)->handle($record);

                Notification::make()->title(__('contexts.notifications.duplicated'))->success()->send();
                redirect(ViewContext::getUrl(['record' => $copy]));
            });
    }

    public static function deleteAction(): Action
    {
        return Action::make('deleteContext')
            ->label(fn (): string => __('contexts.actions.delete'))
            ->icon(Heroicon::OutlinedTrash)
            ->color('danger')
            ->authorize('delete')
            ->requiresConfirmation()
            ->modalHeading(fn (Context $record): string => __('contexts.actions.delete_heading', ['name' => $record->name]))
            ->modalDescription(fn (): string => __('contexts.actions.delete_description'))
            ->action(function (Context $record, Action $action): void {
                try {
                    app(DeleteContext::class)->handle($record);
                } catch (ValidationException $exception) {
                    Notification::make()->title($exception->getMessage())->danger()->send();
                    $action->halt();
                }

                Notification::make()->title(__('contexts.notifications.deleted'))->success()->send();
                redirect(ListContexts::getUrl());
            });
    }

    /**
     * "Contexts" of a site, page, variant or form: which contexts it uses.
     * `$entity` gives the record when it is not the action's own record
     * (a form edited inside the site page).
     *
     * @param  (Closure(): Model)|null  $entity
     */
    public static function linkContextsAction(string $name = 'linkContexts', ?Closure $entity = null): Action
    {
        $resolve = fn (?Model $record): Model => $entity !== null ? $entity() : $record;

        return Action::make($name)
            ->label(fn (): string => __('contexts.actions.link'))
            ->icon(Heroicon::OutlinedSquare3Stack3d)
            ->authorize(fn (?Model $record): bool => Auth::user()?->can('update', $resolve($record)) ?? false)
            ->visible(fn (): bool => Auth::user()?->can('viewAny', Context::class) ?? false)
            ->modalHeading(fn (): string => __('contexts.actions.link'))
            ->modalDescription(fn (): string => __('contexts.actions.link_description'))
            ->modalWidth('lg')
            ->fillForm(fn (?Model $record): array => ['contexts' => $resolve($record)->contexts()->pluck('contexts.id')->all()])
            ->schema([
                Select::make('contexts')
                    ->hiddenLabel()
                    ->multiple()
                    ->searchable()
                    ->options(fn (): array => ContextTree::options())
                    ->placeholder(fn (): string => __('contexts.placeholders.link')),
            ])
            ->action(function (?Model $record, array $data) use ($resolve): void {
                app(LinkContexts::class)->handle($resolve($record), $data['contexts'] ?? []);

                Notification::make()->title(__('contexts.notifications.linked'))->success()->send();
            });
    }
}
