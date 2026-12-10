<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Actions\CreateForm;
use App\Actions\DuplicateForm;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Form;
use App\Models\Site;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;

/**
 * The site's "Forms" tab.
 */
class ManageSiteForms extends ManageRelatedRecords
{
    protected static string $resource = SiteResource::class;

    protected static string $relationship = 'forms';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public static function getNavigationLabel(): string
    {
        return __('forms.navigation');
    }

    public function getBreadcrumb(): string
    {
        return __('forms.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getOwnerRecord()->name;
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('forms.subheading');
    }

    public function table(Table $table): Table
    {
        /** @var Site $site */
        $site = $this->getOwnerRecord();

        return $table
            ->recordTitleAttribute('name')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('leads'))
            ->paginated(false)
            ->recordUrl(fn (Form $record): string => EditSiteForm::getUrl(['record' => $site, 'form' => $record->id]))
            ->emptyStateHeading(fn (): string => __('forms.empty.heading'))
            ->emptyStateDescription(fn (): string => __('forms.empty.description'))
            ->columns([
                TextColumn::make('name')->label(fn (): string => __('forms.fields.name'))->weight('semibold')->searchable(),
                TextColumn::make('fields_count')
                    ->label(fn (): string => __('forms.fields.fields'))
                    ->state(fn (Form $record): int => count($record->fields ?? [])),
                TextColumn::make('rules_count')
                    ->label(fn (): string => __('forms.fields.rules'))
                    ->state(fn (Form $record): int => count($record->rules ?? [])),
                TextColumn::make('leads_count')->label(fn (): string => __('forms.fields.leads'))->numeric(),
                TextColumn::make('updated_at')->label(fn (): string => __('pages.fields.updated_at'))->since(),
            ])
            ->headerActions([
                Action::make('createForm')
                    ->label(fn (): string => __('forms.actions.create'))
                    ->icon(Heroicon::OutlinedPlus)
                    ->authorize('create', Form::class)
                    ->schema([TextInput::make('name')->label(fn (): string => __('forms.fields.name'))->required()->maxLength(80)])
                    ->action(function (array $data) use ($site): void {
                        $form = app(CreateForm::class)->handle($site, $data['name']);

                        $this->redirect(EditSiteForm::getUrl(['record' => $site, 'form' => $form->id]));
                    }),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label(fn (): string => __('forms.actions.edit'))
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->button()
                    ->outlined()
                    ->authorize('update')
                    ->url(fn (Form $record): string => EditSiteForm::getUrl(['record' => $site, 'form' => $record->id])),
                ActionGroup::make([
                    Action::make('duplicate')
                        ->label(fn (): string => __('forms.actions.duplicate'))
                        ->icon(Heroicon::OutlinedDocumentDuplicate)
                        ->authorize('create', Form::class)
                        ->action(function (Form $record): void {
                            app(DuplicateForm::class)->handle($record);

                            Notification::make()->title(__('forms.notifications.duplicated'))->success()->send();
                        }),
                    Action::make('delete')
                        ->label(fn (): string => __('forms.actions.delete'))
                        ->icon(Heroicon::OutlinedTrash)
                        ->color('danger')
                        ->authorize('delete')
                        ->requiresConfirmation()
                        ->modalHeading(fn (): string => __('forms.actions.delete_heading'))
                        ->modalDescription(fn (): string => __('forms.actions.delete_description'))
                        ->action(function (Form $record): void {
                            $record->delete();

                            Notification::make()->title(__('forms.notifications.deleted'))->success()->send();
                        }),
                ]),
            ]);
    }
}
