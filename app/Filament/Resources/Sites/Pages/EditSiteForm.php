<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Actions\SaveForm;
use App\Contracts\DnsResolver;
use App\Filament\Resources\Contexts\ContextResource;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Form;
use App\Models\Page as SitePage;
use App\Models\Site;
use App\PageBuilder\FormSchema;
use App\Support\WebhookUrl;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Throwable;

/**
 * Editor of one form: fields, IF/THEN rules, after submission, integrations
 * and protection. The logic lives in the form; blocks only choose the look.
 *
 * @property-read Schema $form
 */
class EditSiteForm extends Page
{
    use InteractsWithRecord;

    protected static string $resource = SiteResource::class;

    protected string $view = 'filament.resources.sites.pages.edit-site-form';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    #[Locked]
    public int $formId;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(int|string $record, int|string $form): void
    {
        $this->record = $this->resolveRecord($record);
        $model = Form::query()->where('site_id', $this->getRecord()->getKey())->findOrFail($form);

        abort_unless(Auth::user()?->can('update', $model), 403);

        $this->formId = $model->id;
        $this->fillForm($model);
    }

    public static function getNavigationLabel(): string
    {
        return __('forms.navigation');
    }

    public function getBreadcrumb(): ?string
    {
        return $this->model()->name;
    }

    public function getTitle(): string|Htmlable
    {
        return $this->model()->name;
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('forms.editor_subheading');
    }

    public function model(): Form
    {
        return Form::query()->findOrFail($this->formId);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                TextInput::make('name')->label(fn (): string => __('forms.fields.name'))->required()->maxLength(80),
                Grid::make(['default' => 1, 'xl' => 2])->schema([
                    Section::make(fn (): string => __('forms.sections.fields'))
                        ->description(fn (): string => __('forms.sections.fields_description'))
                        ->schema([$this->fieldsRepeater()]),
                    Section::make(fn (): string => __('forms.sections.rules'))
                        ->description(fn (): string => __('forms.sections.rules_description'))
                        ->schema([$this->rulesRepeater()]),
                ]),
                Grid::make(['default' => 1, 'lg' => 3])->schema([
                    Section::make(fn (): string => __('forms.sections.after'))->schema([
                        Radio::make('settings.success_mode')
                            ->label(fn (): string => __('forms.fields.success_mode'))
                            ->options(fn (): array => ['message' => __('forms.success_modes.message'), 'redirect' => __('forms.success_modes.redirect')])
                            ->live(),
                        Textarea::make('settings.success_message')
                            ->label(fn (): string => __('forms.fields.success_message'))
                            ->placeholder(fn (): string => __('forms.public.success'))
                            ->rows(2)
                            ->maxLength(500)
                            ->visible(fn (Get $get): bool => $get('settings.success_mode') !== 'redirect'),
                        Select::make('settings.redirect_page_id')
                            ->label(fn (): string => __('forms.fields.redirect_page'))
                            ->options(fn (): array => $this->site()->pages()->orderBy('path')->get()->mapWithKeys(fn (SitePage $page): array => [$page->id => "{$page->publicPath()} · {$page->title}"])->all())
                            ->visible(fn (Get $get): bool => $get('settings.success_mode') === 'redirect'),
                        TextInput::make('settings.redirect_url')
                            ->label(fn (): string => __('forms.fields.redirect_url'))
                            ->helperText(fn (): string => __('forms.helpers.redirect_url'))
                            ->visible(fn (Get $get): bool => $get('settings.success_mode') === 'redirect'),
                        Toggle::make('settings.pass_utms')->label(fn (): string => __('forms.fields.pass_utms')),
                    ]),
                    Section::make(fn (): string => __('forms.sections.integrations'))->schema([
                        TextInput::make('settings.webhook_url')
                            ->label(fn (): string => __('forms.fields.webhook_url'))
                            ->helperText(fn (): string => __('forms.helpers.webhook_url'))
                            ->url()
                            ->maxLength(2048),
                    ])->headerActions([$this->testWebhookAction()]),
                    Section::make(fn (): string => __('forms.sections.protection'))->schema([
                        Toggle::make('settings.honeypot')->label(fn (): string => __('forms.fields.honeypot')),
                        Toggle::make('settings.block_duplicates')->label(fn (): string => __('forms.fields.block_duplicates')),
                        Toggle::make('settings.consent_required')->label(fn (): string => __('forms.fields.consent_required'))->live(),
                        Textarea::make('settings.consent_text')
                            ->label(fn (): string => __('forms.fields.consent_text'))
                            ->placeholder(fn (): string => __('forms.public.consent_default'))
                            ->rows(2)
                            ->maxLength(500)
                            ->visible(fn (Get $get): bool => (bool) $get('settings.consent_required')),
                    ]),
                ]),
            ]);
    }

    public function save(): void
    {
        abort_unless(Auth::user()?->can('update', $this->model()), 403);

        $state = $this->form->getState();

        try {
            app(SaveForm::class)->handle($this->model(), $state);
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $key => $messages) {
                $this->addError("data.{$key}", $messages[0]);
            }

            Notification::make()->title($exception->validator->errors()->first())->danger()->send();

            return;
        }

        $this->fillForm($this->model());

        Notification::make()->title(__('forms.notifications.saved'))->success()->send();
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            ContextResource::linkContextsAction(entity: fn (): Form => $this->model())->color('gray'),
            Action::make('discard')
                ->label(fn (): string => __('forms.actions.discard'))
                ->color('gray')
                ->action(fn () => $this->fillForm($this->model())),
            Action::make('save')
                ->label(fn (): string => __('forms.actions.save'))
                ->action(fn () => $this->save()),
        ];
    }

    private function site(): Site
    {
        /** @var Site $site */
        $site = $this->getRecord();

        return $site;
    }

    private function fillForm(Form $form): void
    {
        $this->form->fill([
            'name' => $form->name,
            'fields' => $form->fieldList(),
            'rules' => array_values($form->rules ?? []),
            'settings' => $form->resolvedSettings(),
        ]);
    }

    /**
     * Rule sources: the fields being edited plus the UTM parameters.
     *
     * @return array<string, string>
     */
    private function sourceOptions(): array
    {
        $options = [];

        foreach ((array) ($this->data['fields'] ?? []) as $field) {
            $key = (string) (($field['key'] ?? '') !== '' ? $field['key'] : Str::slug((string) ($field['label'] ?? ''), '_'));

            if ($key !== '') {
                $options['field:'.$key] = (string) ($field['label'] ?? $key);
            }
        }

        foreach (FormSchema::UTM_PARAMETERS as $utm) {
            $options['utm:'.$utm] = $utm;
        }

        return $options;
    }

    /**
     * @return array<string, string>
     */
    private function fieldOptions(): array
    {
        return collect($this->sourceOptions())
            ->filter(fn (string $label, string $source): bool => str_starts_with($source, 'field:'))
            ->mapWithKeys(fn (string $label, string $source): array => [substr($source, 6) => $label])
            ->all();
    }

    private function fieldsRepeater(): Repeater
    {
        return Repeater::make('fields')
            ->hiddenLabel()
            ->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextInput::make('label')->label(fn (): string => __('forms.fields.field_label'))->required()->maxLength(120)->live(onBlur: true),
                    Select::make('type')
                        ->label(fn (): string => __('forms.fields.field_type'))
                        ->options(fn (): array => collect(FormSchema::FIELD_TYPES)->mapWithKeys(fn (string $type): array => [$type => __("forms.field_types.{$type}")])->all())
                        ->selectablePlaceholder(false)
                        ->default('text')
                        ->live(),
                    TextInput::make('key')
                        ->label(fn (): string => __('forms.fields.field_key'))
                        ->helperText(fn (): string => __('forms.helpers.field_key'))
                        ->maxLength(40)
                        ->live(onBlur: true),
                    TextInput::make('placeholder')
                        ->label(fn (): string => __('forms.fields.placeholder'))
                        ->maxLength(120)
                        ->hidden(fn (Get $get): bool => in_array($get('type'), ['hidden', 'checkbox', 'multiselect'], true)),
                    TagsInput::make('options')
                        ->label(fn (): string => __('forms.fields.options'))
                        ->helperText(fn (): string => __('forms.helpers.options'))
                        ->visible(fn (Get $get): bool => in_array($get('type'), ['select', 'multiselect'], true))
                        ->columnSpanFull(),
                    Select::make('value')
                        ->label(fn (): string => __('forms.fields.hidden_value'))
                        ->options(fn (): array => array_combine(FormSchema::UTM_PARAMETERS, FormSchema::UTM_PARAMETERS))
                        ->visible(fn (Get $get): bool => $get('type') === 'hidden'),
                    Toggle::make('required')
                        ->label(fn (): string => __('forms.fields.required'))
                        ->hidden(fn (Get $get): bool => $get('type') === 'hidden'),
                ]),
            ])
            ->reorderableWithDragAndDrop(false)
            ->reorderableWithButtons()
            ->collapsible()
            ->collapsed()
            ->itemLabel(fn (array $state): ?string => filled($state['label'] ?? null)
                ? $state['label'].' · '.__('forms.field_types.'.($state['type'] ?? 'text')).(($state['required'] ?? false) ? ' · '.__('forms.fields.required') : '')
                : null)
            ->addActionLabel(fn (): string => __('forms.actions.add_field'))
            ->minItems(1)
            ->live();
    }

    private function rulesRepeater(): Repeater
    {
        return Repeater::make('rules')
            ->hiddenLabel()
            ->schema([
                Grid::make(['default' => 2])->schema([
                    ToggleButtons::make('match')
                        ->label(fn (): string => __('forms.fields.match'))
                        ->options(fn (): array => ['all' => __('forms.match.all'), 'any' => __('forms.match.any')])
                        ->default('all')
                        ->inline()
                        ->grouped(),
                    Toggle::make('enabled')->label(fn (): string => __('forms.fields.enabled'))->default(true),
                ]),
                Repeater::make('conditions')
                    ->label(fn (): string => __('forms.fields.if'))
                    ->schema([
                        Grid::make(['default' => 3])->schema([
                            Select::make('source')->hiddenLabel()->options(fn (): array => $this->sourceOptions())->required()->live(),
                            Select::make('operator')
                                ->hiddenLabel()
                                ->options(fn (): array => collect(FormSchema::OPERATORS)->mapWithKeys(fn (string $operator): array => [$operator => __("forms.operators.{$operator}")])->all())
                                ->default('equals')
                                ->selectablePlaceholder(false)
                                ->live(),
                            TextInput::make('value')->hiddenLabel()->maxLength(255)->hidden(fn (Get $get): bool => in_array($get('operator'), ['empty', 'not_empty'], true)),
                        ]),
                    ])
                    ->reorderable(false)
                    ->addActionLabel(fn (): string => __('forms.actions.add_condition'))
                    ->defaultItems(1)
                    ->minItems(1),
                Repeater::make('actions')
                    ->label(fn (): string => __('forms.fields.then'))
                    ->schema([
                        Grid::make(['default' => 2])->schema([
                            Select::make('type')
                                ->hiddenLabel()
                                ->options(fn (): array => collect(FormSchema::ACTIONS)->mapWithKeys(fn (string $action): array => [$action => __("forms.actions_types.{$action}")])->all())
                                ->default('block')
                                ->selectablePlaceholder(false)
                                ->live(),
                            Select::make('value')
                                ->hiddenLabel()
                                ->options(fn (): array => $this->fieldOptions())
                                ->visible(fn (Get $get): bool => in_array($get('type'), ['hide_field', 'require_field'], true)),
                            TextInput::make('value')
                                ->hiddenLabel()
                                ->placeholder(fn (Get $get): string => __('forms.placeholders.'.($get('type') ?? 'block')))
                                ->maxLength(500)
                                ->visible(fn (Get $get): bool => in_array($get('type'), ['block', 'add_tag', 'redirect'], true)),
                        ]),
                    ])
                    ->reorderable(false)
                    ->addActionLabel(fn (): string => __('forms.actions.add_action'))
                    ->defaultItems(1)
                    ->minItems(1),
            ])
            ->reorderableWithDragAndDrop(false)
            ->reorderableWithButtons()
            ->collapsible()
            ->itemLabel(fn (array $state): string => __('forms.rule_label').' '.(($state['enabled'] ?? true) ? '' : '· '.__('forms.disabled')))
            ->addActionLabel(fn (): string => __('forms.actions.add_rule'))
            ->defaultItems(0);
    }

    private function testWebhookAction(): Action
    {
        return Action::make('testWebhook')
            ->label(fn (): string => __('forms.actions.test_webhook'))
            ->link()
            ->action(function (): void {
                $url = trim((string) ($this->data['settings']['webhook_url'] ?? ''));

                if ($url === '' || ! WebhookUrl::isAllowed($url, app(DnsResolver::class))) {
                    Notification::make()->title(__('forms.validation.webhook'))->danger()->send();

                    return;
                }

                try {
                    $response = Http::timeout(10)->acceptJson()->withoutRedirecting()->post($url, [
                        'event' => 'lead.test',
                        'form' => $this->model()->name,
                        'data' => collect($this->model()->fieldList())->mapWithKeys(fn (array $field): array => [$field['key'] => $field['label']])->all(),
                    ]);

                    Notification::make()
                        ->title(__('forms.notifications.webhook_answered', ['status' => $response->status()]))
                        ->color($response->successful() ? 'success' : 'warning')
                        ->send();
                } catch (Throwable) {
                    Notification::make()->title(__('forms.notifications.webhook_unreachable'))->danger()->send();
                }
            });
    }
}
