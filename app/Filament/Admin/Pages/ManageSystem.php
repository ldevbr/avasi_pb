<?php

namespace App\Filament\Admin\Pages;

use App\Actions\SaveSystemSettings;
use App\Settings\SystemSettings;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Exposed;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

/**
 * Configurações → Sistema: identity, communication and behavior settings
 * stored in `SystemSettings`. Every change applies on the next request.
 */
class ManageSystem extends SettingsPage
{
    protected static string $settings = SystemSettings::class;

    protected static ?string $slug = 'configuracoes/sistema';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    /**
     * Accepted logo formats: PNG, JPG, WEBP and SVG.
     *
     * @var list<string>
     */
    private const array LOGO_TYPES = ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'];

    /**
     * Accepted favicon formats: ICO, PNG and SVG.
     *
     * @var list<string>
     */
    private const array FAVICON_TYPES = ['image/x-icon', 'image/vnd.microsoft.icon', 'image/png', 'image/svg+xml'];

    /**
     * Maximum size of each uploaded branding file, in kilobytes.
     */
    private const int MAX_UPLOAD_KB = 2048;

    public static function getNavigationGroup(): ?string
    {
        return 'settings';
    }

    public static function getNavigationLabel(): string
    {
        return __('navigation.items.system');
    }

    public function getTitle(): string|Htmlable
    {
        return __('settings.system.title');
    }

    public static function canAccess(): bool
    {
        return Auth::user()?->can('settings.system.view') ?? false;
    }

    public function canEdit(): bool
    {
        return Auth::user()?->can('settings.system.update') ?? false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('system')
                    ->columnSpanFull()
                    ->tabs([
                        $this->identityTab(),
                        $this->communicationTab(),
                        $this->behaviorTab(),
                    ]),
            ]);
    }

    /**
     * Saves through `SaveSystemSettings`, which also writes the audit entry.
     */
    #[Exposed]
    public function save(): void
    {
        if (! $this->canEdit()) {
            return;
        }

        $data = $this->form->getState();

        app(SaveSystemSettings::class)->handle(Auth::user(), $data);

        $this->rememberData();

        $this->getSavedNotification()?->send();
    }

    private function identityTab(): Tab
    {
        return Tab::make('identity')
            ->label(fn (): string => __('settings.system.tabs.identity'))
            ->icon(Heroicon::OutlinedSwatch)
            ->columns(2)
            ->schema([
                TextInput::make('site_name')
                    ->label(fn (): string => __('settings.system.fields.site_name'))
                    ->required()
                    ->maxLength(100),
                ColorPicker::make('primary_color')
                    ->label(fn (): string => __('settings.system.fields.primary_color'))
                    ->hex()
                    ->required()
                    ->regex('/^#[0-9a-fA-F]{6}$/'),
                $this->brandingUpload('logo_light_path', self::LOGO_TYPES)
                    ->label(fn (): string => __('settings.system.fields.logo_light'))
                    ->helperText(fn (): string => __('settings.system.fields.logo_helper')),
                $this->brandingUpload('logo_dark_path', self::LOGO_TYPES)
                    ->label(fn (): string => __('settings.system.fields.logo_dark'))
                    ->helperText(fn (): string => __('settings.system.fields.logo_helper')),
                $this->brandingUpload('favicon_path', self::FAVICON_TYPES)
                    ->label(fn (): string => __('settings.system.fields.favicon'))
                    ->helperText(fn (): string => __('settings.system.fields.favicon_helper')),
            ]);
    }

    private function communicationTab(): Tab
    {
        return Tab::make('communication')
            ->label(fn (): string => __('settings.system.tabs.communication'))
            ->icon(Heroicon::OutlinedEnvelope)
            ->columns(2)
            ->schema([
                TextInput::make('mail_from_name')
                    ->label(fn (): string => __('settings.system.fields.mail_from_name'))
                    ->required()
                    ->maxLength(100),
                TextInput::make('mail_from_address')
                    ->label(fn (): string => __('settings.system.fields.mail_from_address'))
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('support_email')
                    ->label(fn (): string => __('settings.system.fields.support_email'))
                    ->email()
                    ->maxLength(255),
                TextInput::make('support_phone')
                    ->label(fn (): string => __('settings.system.fields.support_phone'))
                    ->tel()
                    ->maxLength(30),
                Textarea::make('email_footer')
                    ->label(fn (): string => __('settings.system.fields.email_footer'))
                    ->helperText(fn (): string => __('settings.system.fields.email_footer_helper'))
                    ->rows(3)
                    ->maxLength(1000)
                    ->columnSpanFull(),
            ]);
    }

    private function behaviorTab(): Tab
    {
        return Tab::make('behavior')
            ->label(fn (): string => __('settings.system.tabs.behavior'))
            ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
            ->columns(2)
            ->schema([
                Select::make('timezone')
                    ->label(fn (): string => __('settings.system.fields.timezone'))
                    ->helperText(fn (): string => __('settings.system.fields.timezone_helper'))
                    ->options(fn (): array => array_combine(timezone_identifiers_list(), timezone_identifiers_list()))
                    ->searchable()
                    ->required(),
                Select::make('locale')
                    ->label(fn (): string => __('settings.system.fields.locale'))
                    ->helperText(fn (): string => __('settings.system.fields.locale_helper'))
                    ->options(fn (): array => collect(SystemSettings::LOCALES)
                        ->mapWithKeys(fn (string $locale): array => [$locale => __("settings.system.locales.{$locale}")])
                        ->all())
                    ->required()
                    ->selectablePlaceholder(false),
                Toggle::make('password_reset_enabled')
                    ->label(fn (): string => __('settings.system.fields.password_reset_enabled'))
                    ->helperText(fn (): string => __('settings.system.fields.password_reset_helper'))
                    ->columnSpanFull(),
                Toggle::make('maintenance_enabled')
                    ->label(fn (): string => __('settings.system.fields.maintenance_enabled'))
                    ->helperText(fn (): string => __('settings.system.fields.maintenance_helper'))
                    ->columnSpanFull(),
                Textarea::make('maintenance_message')
                    ->label(fn (): string => __('settings.system.fields.maintenance_message'))
                    ->helperText(fn (): string => __('settings.system.fields.maintenance_message_helper'))
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * File upload stored on the public bucket under `branding/`.
     *
     * @param  list<string>  $acceptedTypes
     */
    private function brandingUpload(string $name, array $acceptedTypes): FileUpload
    {
        return FileUpload::make($name)
            ->disk('s3-public')
            ->directory('branding')
            ->visibility('public')
            ->acceptedFileTypes($acceptedTypes)
            ->maxSize(self::MAX_UPLOAD_KB)
            ->imagePreviewHeight('80');
    }
}
