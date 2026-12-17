<?php

namespace App\Filament\Pages;

use App\Actions\DeleteSavedBlock;
use App\Models\SavedBlock;
use App\PageBuilder\ComponentDefinition;
use App\PageBuilder\ComponentRegistry;
use App\Support\CurrentAccount;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

/**
 * "Biblioteca → Componentes": the component catalog and the blocks saved by
 * the account, with previews. Blocks are added from the page editor.
 */
class ComponentLibrary extends Page
{
    protected static ?string $slug = 'componentes';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected string $view = 'filament.pages.component-library';

    public static function canAccess(): bool
    {
        return app(CurrentAccount::class)->get() !== null && (Auth::user()?->can('components.view') ?? false);
    }

    public static function getNavigationGroup(): ?string
    {
        return 'library';
    }

    public static function getNavigationLabel(): string
    {
        return __('components.library.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return __('components.library.title');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('components.library.subheading');
    }

    /**
     * @return array<string, mixed>
     */
    public function catalog(): array
    {
        $registry = app(ComponentRegistry::class);
        $saved = SavedBlock::query()->latest()->get()->filter(fn (SavedBlock $block): bool => $registry->find($block->component) !== null);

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
                'preview' => route('components.preview', ['component' => $component->key]),
                'thumbnail' => $component->thumbnailUrl(),
                'review' => $component->isInReview(),
            ])->values()->all(),
            'saved' => $saved->map(fn (SavedBlock $block): array => [
                'id' => $block->id,
                'key' => $block->component,
                'label' => $block->name,
                'category' => 'saved',
                'tags' => [$registry->get($block->component)->label()],
                'preview' => route('components.preview', ['component' => $block->component]),
                'thumbnail' => null,
            ])->values()->all(),
        ];
    }

    public function deleteSavedAction(): Action
    {
        return Action::make('deleteSaved')
            ->label(fn (): string => __('components.saved.delete'))
            ->color('danger')
            ->authorize(fn (): bool => Auth::user()?->can('components.delete') ?? false)
            ->requiresConfirmation()
            ->modalHeading(fn (): string => __('components.saved.delete_heading'))
            ->modalDescription(fn (): string => __('components.saved.delete_description'))
            ->action(function (array $arguments): void {
                app(DeleteSavedBlock::class)->handle(SavedBlock::query()->findOrFail($arguments['saved'] ?? null));

                Notification::make()->title(__('components.saved.deleted'))->success()->send();
            });
    }
}
