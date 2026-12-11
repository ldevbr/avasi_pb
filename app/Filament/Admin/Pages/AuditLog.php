<?php

namespace App\Filament\Admin\Pages;

use App\Actions\SaveSystemSettings;
use App\Models\User;
use App\Settings\SystemSettings;
use App\Support\SystemSettingsReader;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

/**
 * Read-only view of administrative changes recorded by
 * spatie/laravel-activitylog.
 */
class AuditLog extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.audit-log';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public static function getNavigationGroup(): ?string
    {
        return 'access';
    }

    public static function getNavigationLabel(): string
    {
        return __('audit.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return __('audit.title');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('audit.subheading');
    }

    /**
     * Translated labels for the `log_name` set by each model or action
     * through the activity log.
     *
     * @return array<string, string>
     */
    public static function logNameLabels(): array
    {
        return collect(['user', 'role', 'permission', 'file', 'folder', 'announcement', 'settings', 'account', 'site', 'domain', 'page', 'theme'])
            ->mapWithKeys(fn (string $name): array => [$name => __("audit.log_names.{$name}")])
            ->all();
    }

    /**
     * Translated labels for the activity `event` column.
     *
     * @return array<string, string>
     */
    public static function eventLabels(): array
    {
        return collect([
            'created', 'updated', 'deleted', 'restored', 'activated', 'deactivated',
            'uploaded', 'renamed', 'moved', 'sent', 'force-deleted',
            'published', 'unpublished', 'scheduled',
        ])
            ->mapWithKeys(fn (string $event): array => [$event => __("audit.events.{$event}")])
            ->all();
    }

    /**
     * Renders a single attribute value for the changes column: null as a dash,
     * booleans as translated yes/no, arrays as JSON and the rest as a string.
     */
    protected static function formatChangeValue(mixed $value): string
    {
        return match (true) {
            $value === null => '—',
            is_bool($value) => __($value ? 'common.yes' : 'common.no'),
            is_scalar($value) => (string) $value,
            default => (string) json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        };
    }

    /**
     * Whether a change is a settings file path recorded only as changed by
     * `SaveSystemSettings`, without its old and new values.
     */
    protected static function isHiddenFileChange(Activity $record, string|int $field, mixed $value): bool
    {
        return $record->log_name === 'settings'
            && in_array($field, SystemSettings::FILE_PROPERTIES, true)
            && $value === SaveSystemSettings::FILE_CHANGED_MARKER;
    }

    public static function canAccess(): bool
    {
        return Auth::user()?->can('audit.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Activity::query()->with('causer'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label(fn (): string => __('audit.columns.date'))
                    ->dateTime(fn (): string => __('common.datetime_format'))
                    ->sortable(),
                TextColumn::make('causer.name')
                    ->label(fn (): string => __('audit.columns.user'))
                    ->default(fn (): string => __('audit.system')),
                TextColumn::make('log_name')
                    ->label(fn (): string => __('audit.columns.entity'))
                    ->formatStateUsing(fn (?string $state): string => self::logNameLabels()[$state] ?? ($state ?? '—'))
                    ->badge(),
                TextColumn::make('event')
                    ->label(fn (): string => __('audit.columns.action'))
                    ->formatStateUsing(fn (?string $state): string => self::eventLabels()[$state] ?? ($state ?? '—')),
                TextColumn::make('changes')
                    ->label(fn (): string => __('audit.columns.changes'))
                    ->state(function (Activity $record): string {
                        $attributes = $record->attribute_changes?->get('attributes') ?? [];
                        $old = $record->attribute_changes?->get('old') ?? [];

                        if ($attributes === []) {
                            return '—';
                        }

                        return collect($attributes)
                            ->map(fn (mixed $newValue, string|int $field): string => self::isHiddenFileChange($record, $field, $newValue)
                                ? "{$field}: ".__('audit.file_changed')
                                : "{$field}: ".self::formatChangeValue($old[$field] ?? null).' → '.self::formatChangeValue($newValue))
                            ->implode('; ');
                    })
                    ->wrap()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('causer_id')
                    ->label(fn (): string => __('audit.filters.user'))
                    ->options(fn () => User::query()->orderBy('name')->pluck('name', 'id'))
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $query, $causerId) => $query->where('causer_id', $causerId)->where('causer_type', User::class),
                    )),
                SelectFilter::make('log_name')
                    ->label(fn (): string => __('audit.filters.entity'))
                    ->options(fn (): array => self::logNameLabels()),
                Filter::make('period')
                    ->label(fn (): string => __('audit.filters.period'))
                    ->schema([
                        DatePicker::make('from')->label(fn (): string => __('audit.filters.from')),
                        DatePicker::make('until')->label(fn (): string => __('audit.filters.until')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $timezone = app(SystemSettingsReader::class)->timezone();

                        return $query
                            ->when($data['from'] ?? null, fn (Builder $query, $date) => $query->where('created_at', '>=', Carbon::parse($date, $timezone)->startOfDay()->utc()))
                            ->when($data['until'] ?? null, fn (Builder $query, $date) => $query->where('created_at', '<=', Carbon::parse($date, $timezone)->endOfDay()->utc()));
                    }),
            ])
            ->emptyStateHeading(fn (): string => __('audit.empty.heading'))
            ->emptyStateDescription(fn (): string => __('audit.empty.description'));
    }
}
