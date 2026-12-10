<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\Pages\Pages\ManagePageVariants;
use App\Models\Page;
use App\Support\CurrentAccount;
use Filament\Resources\Resource;

/**
 * Pages of the account, reached from a site's pages tab (not in the menu).
 * Hosts the "Variants and delivery" screen.
 */
class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $slug = 'paginas';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'title';

    public static function canAccess(): bool
    {
        return app(CurrentAccount::class)->get() !== null && parent::canAccess();
    }

    public static function getModelLabel(): string
    {
        return __('variants.page_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('pages.navigation');
    }

    public static function getPages(): array
    {
        return [
            'variants' => ManagePageVariants::route('/{record}/variantes'),
        ];
    }
}
