<?php

namespace App\Filament\Resources\Announcements\Schemas;

use App\Enums\AnnouncementAudience;
use App\Models\Role;
use App\Models\User;
use App\Support\NotificationCatalog;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label(fn (): string => __('announcements.fields.title'))
                ->required()
                ->maxLength(255),
            RichEditor::make('body')
                ->label(fn (): string => __('announcements.fields.body'))
                ->required()
                ->disableToolbarButtons(['attachFiles'])
                ->columnSpanFull(),
            Select::make('audience_type')
                ->label(fn (): string => __('announcements.fields.audience'))
                ->options(fn (): array => collect(AnnouncementAudience::cases())->mapWithKeys(fn (AnnouncementAudience $case): array => [$case->value => $case->label()])->all())
                ->default(AnnouncementAudience::All->value)
                ->required()
                ->live()
                ->native(false),
            Select::make('audience_ids')
                ->label(fn (Get $get): string => __('announcements.audience.'.($get('audience_type') === AnnouncementAudience::Users->value ? 'users' : 'roles')))
                ->multiple()
                ->searchable()
                ->live()
                ->getSearchResultsUsing(fn (string $search, Get $get): array => $get('audience_type') === AnnouncementAudience::Users->value
                    ? User::query()->where('is_active', true)
                        ->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orderBy('name')->limit(50)->pluck('name', 'id')->all()
                    : self::roleOptions())
                ->getOptionLabelsUsing(fn (array $values, Get $get): array => $get('audience_type') === AnnouncementAudience::Users->value
                    ? User::query()->whereIn('id', $values)->pluck('name', 'id')->all()
                    : array_intersect_key(self::roleOptions(), array_flip($values)))
                ->options(fn (Get $get): array => $get('audience_type') === AnnouncementAudience::Roles->value ? self::roleOptions() : [])
                ->visible(fn (Get $get): bool => $get('audience_type') !== AnnouncementAudience::All->value)
                ->required(fn (Get $get): bool => $get('audience_type') !== AnnouncementAudience::All->value)
                ->dehydrated(fn (Get $get): bool => $get('audience_type') !== AnnouncementAudience::All->value),
            CheckboxList::make('channels')
                ->label(fn (): string => __('announcements.fields.channels'))
                ->options(fn (): array => collect(NotificationCatalog::CHANNELS)->mapWithKeys(fn (string $channel): array => [$channel => NotificationCatalog::channelLabel($channel)])->all())
                ->default(NotificationCatalog::CHANNELS)
                ->required()
                ->helperText(fn (): string => __('announcements.fields.channels_help')),
        ]);
    }

    /**
     * @return array<int, string>
     */
    private static function roleOptions(): array
    {
        return Role::query()->orderBy('name')->get()
            ->mapWithKeys(fn (Role $role): array => [$role->id => Role::label($role->name)])
            ->all();
    }
}
