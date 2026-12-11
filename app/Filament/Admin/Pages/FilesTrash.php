<?php

namespace App\Filament\Admin\Pages;

use App\Actions\ForceDeleteFileEntry;
use App\Actions\RestoreFileEntry;
use App\Models\FileEntry;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Number;

/**
 * Trashed entries (top level of each deletion), with restore and permanent
 * deletion.
 */
class FilesTrash extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.files-trash';

    protected static ?string $slug = 'arquivos/lixeira';

    protected static bool $shouldRegisterNavigation = false;

    public function getTitle(): string|Htmlable
    {
        return __('files.trash_title');
    }

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->can('files.restore') || $user->can('files.force-delete'));
    }

    public function getBreadcrumbs(): array
    {
        return [Files::getUrl() => __('files.title'), static::getUrl() => __('files.trash_navigation')];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => FileEntry::onlyTrashed()
                ->whereDoesntHave('parent', fn (Builder $query) => $query->whereNotNull('deleted_at'))
                ->with('creator')
                ->orderByDesc('deleted_at'))
            ->columns([
                IconColumn::make('type')
                    ->label('')
                    ->icon(fn (FileEntry $record): Heroicon => $record->isFolder() ? Heroicon::OutlinedFolder : Heroicon::OutlinedDocument),
                TextColumn::make('name')->label(fn (): string => __('files.columns.name')),
                TextColumn::make('size')
                    ->label(fn (): string => __('files.columns.size'))
                    ->formatStateUsing(fn (?int $state): string => $state === null ? '—' : Number::fileSize($state))
                    ->placeholder('—'),
                TextColumn::make('creator.name')->label(fn (): string => __('files.columns.created_by'))->placeholder('—'),
                TextColumn::make('deleted_at')->label(fn (): string => __('files.columns.deleted_at'))->dateTime(fn (): string => __('common.datetime_format')),
            ])
            ->recordActions([
                Action::make('restore')
                    ->label(fn (): string => __('files.actions.restore'))
                    ->icon(Heroicon::OutlinedArrowUturnLeft)
                    ->authorize(fn (FileEntry $record): bool => Gate::allows('restore', $record))
                    ->action(function (FileEntry $record): void {
                        app(RestoreFileEntry::class)->handle($this->user(), $record);
                        Notification::make()->success()->title(__('files.notifications.restored'))->send();
                    }),
                Action::make('forceDelete')
                    ->label(fn (): string => __('files.actions.force_delete'))
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading(fn (): string => __('files.actions.force_delete_heading'))
                    ->modalDescription(fn (): string => __('files.actions.force_delete_description'))
                    ->authorize(fn (FileEntry $record): bool => Gate::allows('forceDelete', $record))
                    ->action(function (FileEntry $record): void {
                        app(ForceDeleteFileEntry::class)->handle($this->user(), $record);
                        Notification::make()->success()->title(__('files.notifications.force_deleted'))->send();
                    }),
            ])
            ->emptyStateHeading(fn (): string => __('files.empty.trash'));
    }

    protected function user(): User
    {
        /** @var User */
        return Auth::user();
    }
}
