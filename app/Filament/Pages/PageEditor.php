<?php

namespace App\Filament\Pages;

use App\Actions\AddBlock;
use App\Actions\CreateVariant;
use App\Actions\DuplicateBlock;
use App\Actions\MoveBlock;
use App\Actions\PublishVersion;
use App\Actions\RemoveBlock;
use App\Actions\ReplaceBlockComponent;
use App\Actions\RestoreVersion;
use App\Actions\SaveBlockToLibrary;
use App\Actions\ScheduleVersion;
use App\Actions\UpdateBlock;
use App\Actions\UpdatePageSettings;
use App\Enums\PageState;
use App\Enums\PageVersionStatus;
use App\Filament\Forms\BlockForm;
use App\Filament\Forms\DeliveryAssignmentFields;
use App\Filament\Resources\Pages\Pages\ManagePageVariants;
use App\Filament\Resources\Sites\Pages\ManageSitePages;
use App\Models\Page as SitePage;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\SavedBlock;
use App\PageBuilder\ComponentDefinition;
use App\PageBuilder\ComponentRegistry;
use App\Support\CurrentAccount;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;

/**
 * Full-screen page editor: structure (left), live preview in an iframe
 * (center) and the Block | Page panel (right). Every change is written to
 * the variant's draft right away through the block Actions; Publish puts
 * the draft on the air.
 *
 * @property-read Schema $blockForm
 * @property-read Schema $pageForm
 */
class PageEditor extends Page
{
    protected static ?string $slug = 'editor/{record}';

    protected static bool $shouldRegisterNavigation = false;

    protected static string $layout = 'filament.layouts.editor';

    protected string $view = 'filament.pages.page-editor';

    #[Locked]
    public int $pageId;

    #[Locked]
    public int $variantId;

    public ?string $selectedBlockId = null;

    public string $panel = 'block';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $blockData = [];

    /**
     * @var array<string, mixed>|null
     */
    public ?array $pageData = [];

    private ?SitePage $loadedPage = null;

    private ?PageVariant $loadedVariant = null;

    public static function canAccess(array $parameters = []): bool
    {
        return app(CurrentAccount::class)->get() !== null && (Auth::user()?->can('pages.update') ?? false);
    }

    public function mount(int|string $record): void
    {
        $page = SitePage::query()->findOrFail($record);

        abort_unless(Auth::user()?->can('update', $page), 403);

        $this->pageId = $page->id;
        $this->variantId = ($page->variants()->find(request()->integer('variant')) ?? $page->mainVariant()->firstOrFail())->id;
        $this->selectedBlockId = $this->blocks()[0]['id'] ?? null;

        $this->fillBlockForm();
        $this->pageForm->fill([
            'title' => $page->title,
            'path' => $page->path,
            'meta_description' => $page->meta_description,
            'noindex' => $page->noindex,
        ]);

        if (request()->boolean('history')) {
            $this->defaultAction = 'history';
        }
    }

    public function getTitle(): string|Htmlable
    {
        return $this->page()->publicPath().' · '.$this->page()->title;
    }

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    // State

    public function page(): SitePage
    {
        return $this->loadedPage ??= SitePage::query()->with(['site.primaryDomain', 'site.themeRecord'])->findOrFail($this->pageId);
    }

    public function variant(): PageVariant
    {
        return $this->loadedVariant ??= PageVariant::query()->with(['draftVersion', 'publishedVersion'])->findOrFail($this->variantId);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function blocks(): array
    {
        return $this->variant()->workingBlocks();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function selectedBlock(): ?array
    {
        foreach ($this->blocks() as $block) {
            if ($block['id'] === $this->selectedBlockId) {
                return $block;
            }
        }

        return null;
    }

    public function componentOf(array $block): ?ComponentDefinition
    {
        return app(ComponentRegistry::class)->find((string) ($block['component'] ?? ''));
    }

    public function state(): PageState
    {
        return $this->page()->state();
    }

    public function hasDraft(): bool
    {
        return $this->variant()->draftVersion !== null;
    }

    /**
     * @return Collection<int, PageVariant>
     */
    public function variants(): Collection
    {
        return $this->page()->variants()->with('draftVersion')->get();
    }

    public function variantUrl(int $variantId): string
    {
        return static::getUrl(['record' => $this->pageId, 'variant' => $variantId]);
    }

    public function variantsUrl(): string
    {
        return ManagePageVariants::getUrl(['record' => $this->pageId]);
    }

    public function addVariant(): void
    {
        $this->authorizeEditing();

        $variant = app(CreateVariant::class)->handle($this->page(), $this->variant(), null, Auth::user());

        $this->redirect($this->variantUrl($variant->id));
    }

    public function previewUrl(): string
    {
        return route('pages.preview', ['page' => $this->pageId, 'variant' => $this->variantId, 'editor' => 1]);
    }

    public function fullPreviewUrl(): string
    {
        return route('pages.preview', ['page' => $this->pageId, 'variant' => $this->variantId]);
    }

    public function backUrl(): string
    {
        return ManageSitePages::getUrl(['record' => $this->page()->site_id]);
    }

    /**
     * Catalog for the component store: categories, components and the
     * account's saved blocks.
     *
     * @return array<string, mixed>
     */
    public function storeCatalog(): array
    {
        $registry = app(ComponentRegistry::class);
        $saved = Auth::user()?->can('components.view')
            ? SavedBlock::query()->latest()->get()->filter(fn (SavedBlock $block): bool => $registry->find($block->component) !== null)
            : collect();

        return [
            'categories' => collect($registry->categoryCounts())
                ->map(fn (int $count, string $category): array => ['key' => $category, 'label' => __('components.categories.'.$category), 'count' => $count])
                ->values()
                ->prepend(['key' => 'saved', 'label' => __('components.categories.saved'), 'count' => $saved->count()])
                ->all(),
            'components' => collect($registry->all())->map(fn (ComponentDefinition $component): array => [
                'key' => $component->key,
                'label' => $component->label(),
                'description' => $component->description(),
                'category' => $component->category,
                'tags' => $component->tagLabels(),
                'preview' => route('components.preview', ['component' => $component->key, 'site' => $this->page()->site_id]),
                'thumbnail' => $component->thumbnailUrl(),
                'review' => $component->isInReview(),
            ])->values()->all(),
            'saved' => $saved->map(fn (SavedBlock $block): array => [
                'id' => $block->id,
                'key' => $block->component,
                'label' => $block->name,
                'category' => 'saved',
                'tags' => [$registry->get($block->component)->label()],
                'preview' => route('components.preview', ['component' => $block->component, 'site' => $this->page()->site_id]),
                'thumbnail' => null,
            ])->values()->all(),
        ];
    }

    // Forms

    public function blockForm(Schema $schema): Schema
    {
        $block = $this->selectedBlock();
        $component = $block === null ? null : $this->componentOf($block);

        return $schema
            ->statePath('blockData')
            ->components($component === null ? [] : BlockForm::components(
                $component,
                $this->page()->site,
                $this->blocks(),
                $block['id'],
                fn () => $this->resetBlockColors(),
            ));
    }

    public function pageForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('pageData')
            ->components([
                TextInput::make('title')
                    ->label(fn (): string => __('pages.fields.title'))
                    ->helperText(fn (): string => __('pages.helpers.title'))
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true),
                TextInput::make('path')
                    ->label(fn (): string => __('pages.fields.address'))
                    ->prefix(fn (): string => ($this->page()->site->primaryDomain?->hostname ?? '').'/')
                    ->helperText(fn (): ?string => $this->page()->is_home ? __('pages.helpers.home_path') : null)
                    ->required()
                    ->maxLength(200)
                    ->live(onBlur: true),
                Textarea::make('meta_description')
                    ->label(fn (): string => __('pages.fields.meta_description'))
                    ->helperText(fn (): string => __('pages.helpers.meta_description'))
                    ->rows(4)
                    ->maxLength(320)
                    ->live(onBlur: true),
                Toggle::make('noindex')
                    ->label(fn (): string => __('pages.fields.noindex'))
                    ->helperText(fn (): string => __('pages.helpers.noindex'))
                    ->live(),
            ]);
    }

    public function updatedBlockData(): void
    {
        $this->saveSelectedBlock();
    }

    public function updatedPageData(): void
    {
        $this->authorizeEditing();

        try {
            app(UpdatePageSettings::class)->handle($this->page(), $this->pageForm->getState());
        } catch (ValidationException $exception) {
            $this->addPrefixedErrors('pageData', $exception);

            return;
        }

        $this->loadedPage = null;
        $this->dispatch('pb-preview-reload');
    }

    // Structure operations (called from the view)

    public function selectBlock(string $blockId): void
    {
        $this->selectedBlockId = $blockId;
        $this->panel = 'block';
        $this->fillBlockForm();
        $this->dispatch('pb-preview-select', block: $blockId);
    }

    public function addComponent(string $componentKey, ?int $savedBlockId = null): void
    {
        $this->authorizeEditing();

        $saved = $savedBlockId === null ? null : SavedBlock::query()->findOrFail($savedBlockId);
        $block = app(AddBlock::class)->handle($this->variant(), $componentKey, $this->selectedBlock() !== null ? $this->selectedBlockId : null, $saved, Auth::user());

        $this->afterStructureChange($block['id']);

        Notification::make()
            ->title(__('editor.notifications.added', ['component' => $this->componentOf($block)?->label()]))
            ->success()
            ->send();
    }

    public function replaceComponent(string $componentKey): void
    {
        $this->authorizeEditing();

        if ($this->selectedBlock() === null) {
            return;
        }

        app(ReplaceBlockComponent::class)->handle($this->variant(), $this->selectedBlockId, $componentKey, Auth::user());

        $this->afterStructureChange($this->selectedBlockId);
    }

    public function moveBlock(string $blockId, int $direction): void
    {
        $this->authorizeEditing();

        app(MoveBlock::class)->handle($this->variant(), $blockId, $direction, Auth::user());

        $this->afterStructureChange($blockId);
    }

    public function duplicateBlock(string $blockId): void
    {
        $this->authorizeEditing();

        $copy = app(DuplicateBlock::class)->handle($this->variant(), $blockId, Auth::user());

        $this->afterStructureChange($copy['id']);
    }

    public function toggleHidden(string $blockId): void
    {
        $this->authorizeEditing();

        $block = collect($this->blocks())->firstWhere('id', $blockId);

        if ($block !== null) {
            app(UpdateBlock::class)->handle($this->variant(), $blockId, ['hidden' => ! ($block['hidden'] ?? false)], Auth::user());
            $this->afterStructureChange($blockId);
        }
    }

    public function toggleMobile(string $blockId): void
    {
        $this->authorizeEditing();

        $block = collect($this->blocks())->firstWhere('id', $blockId);

        if ($block !== null) {
            app(UpdateBlock::class)->handle($this->variant(), $blockId, ['visibility' => ['mobile' => ! ($block['visibility']['mobile'] ?? true)]], Auth::user());
            $this->afterStructureChange($blockId);
        }
    }

    public function resetBlockColors(): void
    {
        $this->authorizeEditing();

        $block = $this->selectedBlock();
        $component = $block === null ? null : $this->componentOf($block);

        if ($component === null) {
            return;
        }

        app(UpdateBlock::class)->handle($this->variant(), $block['id'], ['colors' => array_fill_keys(array_keys($component->colors), null)], Auth::user());

        $this->afterStructureChange($block['id']);
    }

    public function restoreVersion(int $versionId): void
    {
        $this->authorizeEditing();

        $version = PageVersion::query()->where('page_variant_id', $this->variantId)->findOrFail($versionId);
        app(RestoreVersion::class)->handle($version, Auth::user());

        $this->unmountAction();
        $this->afterStructureChange($this->selectedBlockId);

        Notification::make()->title(__('editor.notifications.restored'))->success()->send();
    }

    // Actions

    public function publishAction(): Action
    {
        return Action::make('publish')
            ->label(fn (): string => __('editor.actions.publish'))
            ->authorize(fn (): bool => Auth::user()?->can('publish', $this->page()) ?? false)
            ->disabled(fn (): bool => ! $this->variants()->contains(fn (PageVariant $variant): bool => $variant->draftVersion !== null))
            ->modalHeading(fn (): string => __('editor.publish.heading', ['path' => $this->page()->publicPath()]))
            ->modalDescription(fn (): string => __('editor.publish.description'))
            ->modalSubmitActionLabel(fn (): string => __('editor.actions.publish'))
            ->modalWidth(Width::Large)
            ->schema([
                CheckboxList::make('variants')
                    ->label(fn (): string => __('editor.publish.variants'))
                    ->options(fn (): array => $this->variants()
                        ->filter(fn (PageVariant $variant): bool => $variant->draftVersion !== null)
                        ->mapWithKeys(fn (PageVariant $variant): array => [$variant->id => __('editor.publish.variant_option', ['variant' => $variant->label()])])
                        ->all())
                    ->default(fn (): array => $this->hasDraft() ? [$this->variantId] : [])
                    ->required(),
                Radio::make('when')
                    ->label(fn (): string => __('editor.publish.when'))
                    ->options(fn (): array => ['now' => __('editor.publish.now'), 'schedule' => __('editor.publish.schedule')])
                    ->default('now')
                    ->live(),
                DateTimePicker::make('scheduled_for')
                    ->label(fn (): string => __('editor.publish.scheduled_for'))
                    ->seconds(false)
                    ->minDate(now())
                    ->visible(fn (Get $get): bool => $get('when') === 'schedule')
                    ->required(fn (Get $get): bool => $get('when') === 'schedule'),
                TextInput::make('note')
                    ->label(fn (): string => __('editor.publish.note'))
                    ->placeholder(fn (): string => __('editor.publish.note_placeholder'))
                    ->maxLength(255),
            ])
            ->action(function (array $data): void {
                $variants = $this->page()->variants()->whereKey($data['variants'] ?? [])->get()
                    ->filter(fn (PageVariant $variant): bool => $variant->draftVersion()->exists());

                if (($data['when'] ?? 'now') === 'schedule') {
                    $at = Carbon::parse($data['scheduled_for']);
                    $variants->each(fn (PageVariant $variant) => app(ScheduleVersion::class)->handle($variant, $at, Auth::user(), $data['note'] ?? null));

                    Notification::make()
                        ->title(__('editor.notifications.scheduled', ['at' => $at->translatedFormat(__('common.datetime_format'))]))
                        ->success()
                        ->send();
                } else {
                    $variants->each(fn (PageVariant $variant) => app(PublishVersion::class)->handle($variant, Auth::user(), $data['note'] ?? null));

                    Notification::make()->title(__('editor.notifications.published'))->success()->send();
                }

                $this->afterStructureChange($this->selectedBlockId);
            });
    }

    public function saveDraftAction(): Action
    {
        return Action::make('saveDraft')
            ->label(fn (): string => __('editor.actions.save_draft'))
            ->color('gray')
            ->action(function (): void {
                if ($this->saveSelectedBlock()) {
                    Notification::make()->title(__('editor.notifications.draft_saved'))->success()->send();
                }
            });
    }

    public function deliveryAction(): Action
    {
        return DeliveryAssignmentFields::pageAction(fn (): SitePage => $this->page());
    }

    public function historyAction(): Action
    {
        return Action::make('history')
            ->label(fn (): string => __('editor.actions.history'))
            ->color('gray')
            ->slideOver()
            ->modalHeading(fn (): string => __('editor.history.heading'))
            ->modalDescription(fn (): string => __('editor.history.description'))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel(fn (): string => __('editor.actions.close'))
            ->modalContent(fn () => view('filament.page-builder.history', [
                'versions' => PageVersion::query()
                    ->where('page_variant_id', $this->variantId)
                    ->where('status', '!=', PageVersionStatus::Draft)
                    ->with('author')
                    ->orderByRaw("case status when 'scheduled' then 0 when 'published' then 1 else 2 end")
                    ->latest('published_at')
                    ->latest('id')
                    ->limit(30)
                    ->get(),
            ]));
    }

    public function removeBlockAction(): Action
    {
        return Action::make('removeBlock')
            ->label(fn (): string => __('editor.block_menu.remove'))
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(fn (): string => __('editor.remove.heading'))
            ->modalDescription(fn (): string => __('editor.remove.description'))
            ->action(function (array $arguments): void {
                $this->authorizeEditing();

                app(RemoveBlock::class)->handle($this->variant(), (string) ($arguments['block'] ?? ''), Auth::user());

                $this->afterStructureChange(null);
            });
    }

    public function saveBlockAction(): Action
    {
        return Action::make('saveBlock')
            ->label(fn (): string => __('editor.block_menu.save'))
            ->authorize(fn (): bool => Auth::user()?->can('components.create') ?? false)
            ->modalHeading(fn (): string => __('editor.block_menu.save'))
            ->modalDescription(fn (): string => __('editor.save_block.description'))
            ->modalWidth(Width::Medium)
            ->fillForm(fn (array $arguments): array => [
                'name' => $this->componentOf((array) collect($this->blocks())->firstWhere('id', $arguments['block'] ?? null))?->label(),
            ])
            ->schema([
                TextInput::make('name')->label(fn (): string => __('editor.save_block.name'))->required()->maxLength(120),
            ])
            ->action(function (array $data, array $arguments): void {
                app(SaveBlockToLibrary::class)->handle($this->variant(), (string) ($arguments['block'] ?? ''), $data['name'], Auth::user());

                Notification::make()->title(__('editor.notifications.block_saved'))->success()->send();
            });
    }

    // Internals

    /**
     * Writes the panel form to the selected block. Returns false when the
     * form is invalid (errors are shown on the fields).
     */
    private function saveSelectedBlock(): bool
    {
        $this->authorizeEditing();

        $block = $this->selectedBlock();
        $component = $block === null ? null : $this->componentOf($block);

        if ($component === null) {
            return true;
        }

        try {
            app(UpdateBlock::class)->handle($this->variant(), $block['id'], BlockForm::fromState($component, $this->blockForm->getState()), Auth::user());
        } catch (ValidationException $exception) {
            if (! str_starts_with((string) array_key_first($exception->errors()), 'blockData.')) {
                $this->addPrefixedErrors('blockData', $exception);
            }

            return false;
        }

        $this->loadedVariant = null;
        $this->dispatch('pb-preview-reload');

        return true;
    }

    private function fillBlockForm(): void
    {
        $this->cacheSchema('blockForm', null);

        $block = $this->selectedBlock();
        $component = $block === null ? null : $this->componentOf($block);

        $this->blockForm->fill($component === null ? [] : BlockForm::toState($component, $block));
    }

    private function afterStructureChange(?string $selectBlockId): void
    {
        $this->loadedVariant = null;
        $this->loadedPage = null;

        $ids = array_column($this->blocks(), 'id');
        $this->selectedBlockId = in_array($selectBlockId, $ids, true) ? $selectBlockId : ($ids[0] ?? null);

        $this->fillBlockForm();
        $this->dispatch('pb-preview-reload', block: $this->selectedBlockId);
    }

    private function authorizeEditing(): void
    {
        abort_unless(Auth::user()?->can('update', $this->page()), 403);
    }

    private function addPrefixedErrors(string $prefix, ValidationException $exception): void
    {
        foreach ($exception->errors() as $key => $messages) {
            $this->addError("{$prefix}.{$key}", $messages[0]);
        }
    }
}
