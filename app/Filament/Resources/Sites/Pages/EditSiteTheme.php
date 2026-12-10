<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Actions\ResetSiteTheme;
use App\Actions\SaveSiteTheme;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Site;
use App\PageBuilder\Theme;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

/**
 * The site's "Theme" tab: the tokens every block reads through CSS
 * variables, with a live preview.
 *
 * @property-read Schema $form
 */
class EditSiteTheme extends Page
{
    use InteractsWithRecord;

    protected static string $resource = SiteResource::class;

    protected string $view = 'filament.resources.sites.pages.edit-site-theme';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('themes.navigation');
    }

    public static function canAccess(array $parameters = []): bool
    {
        return parent::canAccess($parameters) && (Auth::user()?->can('themes.view') ?? false);
    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);

        abort_unless(Auth::user()?->can('view', $this->getRecord()), 403);

        $this->form->fill($this->site()->theme()->toArray());
    }

    public function getBreadcrumb(): ?string
    {
        return __('themes.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getRecord()->name;
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('themes.subheading');
    }

    public function form(Schema $schema): Schema
    {
        $colorFields = array_map(
            fn (string $token): ColorPicker => ColorPicker::make("colors.{$token}")
                ->label(fn (): string => __("themes.colors.{$token}"))
                ->regex('/^#[0-9A-Fa-f]{6}$/')
                ->required()
                ->live(debounce: 300),
            array_keys(Theme::DEFAULT_COLORS),
        );

        $fonts = fn (): array => collect(Theme::FONTS)
            ->mapWithKeys(fn (array $font, string $key): array => [$key => $font['family'] ?? __('themes.fonts.system')])
            ->all();

        return $schema
            ->statePath('data')
            ->disabled(fn (): bool => ! (Auth::user()?->can('themes.update') ?? false))
            ->components([
                Section::make(fn (): string => __('themes.sections.colors'))
                    ->description(fn (): string => __('themes.sections.colors_description'))
                    ->schema([Grid::make(['default' => 1, 'sm' => 2])->schema($colorFields)]),
                Section::make(fn (): string => __('themes.sections.typography'))
                    ->schema([
                        Grid::make(['default' => 1, 'sm' => 2])->schema([
                            Select::make('heading_font')
                                ->label(fn (): string => __('themes.fields.heading_font'))
                                ->options($fonts)
                                ->selectablePlaceholder(false)
                                ->required()
                                ->live(),
                            Select::make('body_font')
                                ->label(fn (): string => __('themes.fields.body_font'))
                                ->options($fonts)
                                ->selectablePlaceholder(false)
                                ->required()
                                ->live(),
                        ]),
                        ToggleButtons::make('scale')
                            ->label(fn (): string => __('themes.fields.scale'))
                            ->options(fn (): array => collect(Theme::SCALES)->keys()->mapWithKeys(fn (string $scale): array => [$scale => __("themes.scales.{$scale}")])->all())
                            ->inline()
                            ->grouped()
                            ->required()
                            ->live(),
                    ]),
                Section::make(fn (): string => __('themes.sections.shape'))
                    ->schema([
                        ToggleButtons::make('radius')
                            ->label(fn (): string => __('themes.fields.radius'))
                            ->options(fn (): array => collect(Theme::RADII)->keys()->mapWithKeys(fn (string $radius): array => [$radius => __("themes.radii.{$radius}")])->all())
                            ->inline()
                            ->grouped()
                            ->required()
                            ->live(),
                        ToggleButtons::make('buttons')
                            ->label(fn (): string => __('themes.fields.buttons'))
                            ->options(fn (): array => collect(Theme::BUTTON_STYLES)->mapWithKeys(fn (string $style): array => [$style => __("themes.buttons.{$style}")])->all())
                            ->inline()
                            ->grouped()
                            ->required()
                            ->live(),
                    ]),
            ]);
    }

    /**
     * Theme as currently typed in the form (invalid values use defaults).
     */
    public function previewTheme(): Theme
    {
        return Theme::fromArray($this->data);
    }

    public function save(): void
    {
        abort_unless(Auth::user()?->can('themes.update'), 403);

        app(SaveSiteTheme::class)->handle($this->site(), $this->form->getState());

        Notification::make()->title(__('themes.notifications.saved'))->success()->send();
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('reset')
                ->label(fn (): string => __('themes.actions.reset'))
                ->color('gray')
                ->visible(fn (): bool => Auth::user()?->can('themes.update') ?? false)
                ->requiresConfirmation()
                ->modalHeading(fn (): string => __('themes.actions.reset_heading'))
                ->modalDescription(fn (): string => __('themes.actions.reset_description'))
                ->action(function (): void {
                    $theme = app(ResetSiteTheme::class)->handle($this->site());
                    $this->form->fill($theme->toArray());

                    Notification::make()->title(__('themes.notifications.reset'))->success()->send();
                }),
            Action::make('save')
                ->label(fn (): string => __('themes.actions.save'))
                ->visible(fn (): bool => Auth::user()?->can('themes.update') ?? false)
                ->action(fn () => $this->save()),
        ];
    }

    private function site(): Site
    {
        /** @var Site $site */
        $site = $this->getRecord();

        return $site;
    }
}
