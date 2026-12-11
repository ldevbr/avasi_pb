<?php

namespace App\Filament\Admin\Pages;

use App\Actions\CreateFolder;
use App\Actions\MoveFileEntry;
use App\Actions\RenameFileEntry;
use App\Actions\TrashFileEntry;
use App\Actions\UploadFile;
use App\Models\FileEntry;
use App\Models\User;
use App\Support\FileTypeRules;
use App\Support\MediaUrl;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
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
use Illuminate\Support\HtmlString;
use Illuminate\Support\Number;
use InvalidArgumentException;
use Livewire\Attributes\Url;

/**
 * Folder navigation and file management over a single Filament table.
 */
class Files extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.files';

    protected static ?string $slug = 'arquivos';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    #[Url]
    public ?int $folder = null;

    public static function getNavigationGroup(): ?string
    {
        return 'files';
    }

    public static function getNavigationLabel(): string
    {
        return __('files.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return __('files.title');
    }

    public static function canAccess(): bool
    {
        return Auth::user()?->can('viewAny', FileEntry::class) ?? false;
    }

    public function currentFolder(): ?FileEntry
    {
        if ($this->folder === null) {
            return null;
        }

        $folder = FileEntry::query()->where('type', 'folder')->find($this->folder);

        if ($folder === null) {
            $this->folder = null;
        }

        return $folder;
    }

    /**
     * @return array<string, string>
     */
    public function getBreadcrumbs(): array
    {
        $current = $this->currentFolder();

        if ($current === null) {
            return [];
        }

        $crumbs = [static::getUrl() => __('files.root')];

        foreach ($current->ancestors() as $ancestor) {
            $crumbs[static::getUrl(['folder' => $ancestor->getKey()])] = $ancestor->name;
        }

        $crumbs[static::getUrl(['folder' => $current->getKey()])] = $current->name;

        return $crumbs;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createFolder')
                ->label(fn (): string => __('files.actions.create_folder'))
                ->icon(Heroicon::OutlinedFolderPlus)
                ->authorize(fn (): bool => Gate::allows('createFolder', FileEntry::class))
                ->schema([
                    TextInput::make('name')->label(fn (): string => __('files.fields.name'))->required()->maxLength(255),
                ])
                ->action(function (array $data): void {
                    app(CreateFolder::class)->handle($this->user(), $this->currentFolder(), $data['name']);
                    Notification::make()->success()->title(__('files.notifications.folder_created'))->send();
                }),
            Action::make('upload')
                ->label(fn (): string => __('files.actions.upload'))
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->authorize(fn (): bool => Gate::allows('create', FileEntry::class))
                ->schema([
                    FileUpload::make('files')
                        ->label(fn (): string => __('files.fields.files'))
                        ->multiple()
                        ->required()
                        ->storeFiles(false)
                        ->maxSize(config('files.max_upload_kb')),
                ])
                ->action(function (array $data): void {
                    $folder = $this->currentFolder();

                    try {
                        foreach ($data['files'] as $file) {
                            app(UploadFile::class)->handle($this->user(), $folder, $file);
                        }
                    } catch (InvalidArgumentException $exception) {
                        Notification::make()->danger()->title(__('files.notifications.failed'))->body($exception->getMessage())->send();

                        return;
                    }

                    Notification::make()->success()->title(__('files.notifications.uploaded'))->send();
                }),
            Action::make('trash')
                ->label(fn (): string => __('files.actions.trash'))
                ->icon(Heroicon::OutlinedTrash)
                ->color('gray')
                ->url(fn (): string => FilesTrash::getUrl())
                ->visible(fn (): bool => FilesTrash::canAccess()),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => FileEntry::query()
                ->when(
                    $this->currentFolder() === null,
                    fn (Builder $query) => $query->whereNull('parent_id'),
                    fn (Builder $query) => $query->where('parent_id', $this->folder),
                )
                ->with('media')
                ->orderByDesc('type')
                ->orderBy('name'))
            ->paginated([25, 50, 100])
            ->recordUrl(fn (FileEntry $record): ?string => $record->isFolder() ? static::getUrl(['folder' => $record->getKey()]) : null)
            ->columns([
                IconColumn::make('type')
                    ->label('')
                    ->icon(fn (FileEntry $record): Heroicon => $record->isFolder() ? Heroicon::OutlinedFolder : Heroicon::OutlinedDocument)
                    ->color(fn (FileEntry $record): string => $record->isFolder() ? 'warning' : 'gray'),
                TextColumn::make('name')->label(fn (): string => __('files.columns.name'))->searchable(),
                TextColumn::make('size')
                    ->label(fn (): string => __('files.columns.size'))
                    ->formatStateUsing(fn (?int $state): string => $state === null ? '—' : Number::fileSize($state))
                    ->placeholder('—'),
                TextColumn::make('updated_at')
                    ->label(fn (): string => __('files.columns.updated_at'))
                    ->dateTime(fn (): string => __('common.datetime_format')),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label(fn (): string => __('files.actions.preview'))
                    ->icon(Heroicon::OutlinedEye)
                    ->visible(fn (FileEntry $record): bool => ! $record->isFolder() && FileTypeRules::canPreviewInline($record->mime_type))
                    ->authorize(fn (FileEntry $record): bool => Gate::allows('view', $record))
                    ->modalHeading(fn (FileEntry $record): string => $record->name)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel(fn (): string => __('actions.close'))
                    ->modalWidth('5xl')
                    ->modalContent(fn (FileEntry $record): HtmlString => $this->previewContent($record)),
                Action::make('download')
                    ->label(fn (): string => __('files.actions.download'))
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->visible(fn (FileEntry $record): bool => ! $record->isFolder() && $record->getFirstMedia('file') !== null)
                    ->authorize(fn (FileEntry $record): bool => Gate::allows('view', $record))
                    ->action(fn (FileEntry $record) => $this->redirect(MediaUrl::for($record->getFirstMedia('file')))),
                Action::make('rename')
                    ->label(fn (): string => __('files.actions.rename'))
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->authorize(fn (FileEntry $record): bool => Gate::allows('update', $record))
                    ->fillForm(fn (FileEntry $record): array => ['name' => $record->name])
                    ->schema([
                        TextInput::make('name')->label(fn (): string => __('files.fields.name'))->required()->maxLength(255),
                    ])
                    ->action(function (FileEntry $record, array $data): void {
                        try {
                            app(RenameFileEntry::class)->handle($this->user(), $record, $data['name']);
                        } catch (InvalidArgumentException $exception) {
                            Notification::make()->danger()->title(__('files.notifications.failed'))->body($exception->getMessage())->send();

                            return;
                        }

                        Notification::make()->success()->title(__('files.notifications.renamed'))->send();
                    }),
                Action::make('move')
                    ->label(fn (): string => __('files.actions.move'))
                    ->icon(Heroicon::OutlinedArrowRightCircle)
                    ->authorize(fn (FileEntry $record): bool => Gate::allows('update', $record))
                    ->schema(fn (FileEntry $record): array => [
                        Select::make('target')
                            ->label(fn (): string => __('files.fields.destination'))
                            ->placeholder(fn (): string => __('files.fields.root'))
                            ->options(fn (): array => $this->moveTargets($record))
                            ->searchable(),
                    ])
                    ->action(function (FileEntry $record, array $data): void {
                        try {
                            $target = filled($data['target'] ?? null) ? FileEntry::query()->findOrFail($data['target']) : null;
                            app(MoveFileEntry::class)->handle($this->user(), $record, $target);
                        } catch (InvalidArgumentException $exception) {
                            Notification::make()->danger()->title(__('files.notifications.failed'))->body($exception->getMessage())->send();

                            return;
                        }

                        Notification::make()->success()->title(__('files.notifications.moved'))->send();
                    }),
                Action::make('trash')
                    ->label(fn (): string => __('files.actions.delete'))
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->authorize(fn (FileEntry $record): bool => Gate::allows('delete', $record))
                    ->action(function (FileEntry $record): void {
                        app(TrashFileEntry::class)->handle($this->user(), $record);
                        Notification::make()->success()->title(__('files.notifications.trashed'))->send();
                    }),
            ])
            ->emptyStateHeading(fn (): string => __('files.empty.heading'))
            ->emptyStateDescription(fn (): string => __('files.empty.description'));
    }

    /**
     * Folders the entry can move to: every non-trashed folder except itself
     * and its descendants, labelled with their full path.
     *
     * @return array<int, string>
     */
    protected function moveTargets(FileEntry $entry): array
    {
        $excluded = [$entry->getKey(), ...$entry->descendantIds()];

        return FileEntry::query()
            ->where('type', 'folder')
            ->whereNotIn('id', $excluded)
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (FileEntry $folder): array => [
                $folder->getKey() => $folder->ancestors()->pluck('name')->push($folder->name)->implode(' / '),
            ])
            ->all();
    }

    protected function previewContent(FileEntry $record): HtmlString
    {
        $media = $record->getFirstMedia('file');

        if ($media === null) {
            return new HtmlString('');
        }

        $url = e(MediaUrl::for($media, inline: true));

        return new HtmlString($media->mime_type === 'application/pdf'
            ? "<iframe src=\"{$url}\" class=\"w-full\" style=\"height: 75vh\"></iframe>"
            : "<img src=\"{$url}\" alt=\"\" class=\"mx-auto max-h-[75vh]\">");
    }

    protected function user(): User
    {
        /** @var User */
        return Auth::user();
    }
}
