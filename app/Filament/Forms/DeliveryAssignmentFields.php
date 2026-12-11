<?php

namespace App\Filament\Forms;

use App\Actions\SaveDeliveryAssignment;
use App\Filament\Resources\DeliveryProfiles\DeliveryProfileResource;
use App\Models\DeliveryProfile;
use App\Models\Domain;
use App\Models\Page;
use App\Models\PageVariant;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;

final class DeliveryAssignmentFields
{
    /** @param Closure(): Page $page */
    public static function pageAction(Closure $page): Action
    {
        return Action::make('delivery')
            ->label(fn (): string => __('delivery_profiles.edit_page'))
            ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
            ->color('gray')
            ->authorize(fn (): bool => Gate::allows('update', $page()) && Gate::allows('viewAny', DeliveryProfile::class))
            ->modalHeading(fn (): string => __('delivery_profiles.edit_page'))
            ->modalDescription(fn (): string => __('delivery_profiles.variant_intro', ['path' => $page()->publicPath()]))
            ->fillForm(fn (): array => $page()->only(['delivery_profile_id', 'matched_variant_id', 'fallback_variant_id', 'fallback_page_id']))
            ->schema(fn (): array => self::for($page()))
            ->action(function (array $data) use ($page): void {
                app(SaveDeliveryAssignment::class)->handle(
                    $page(),
                    $data['delivery_profile_id'] ?? null,
                    $data['fallback_page_id'] ?? null,
                    $data['matched_variant_id'] ?? null,
                    $data['fallback_variant_id'] ?? null,
                );

                Notification::make()->title(__('delivery_profiles.assignment_saved'))->success()->send();
            });
    }

    /** @return list<Select> */
    public static function for(Domain|Page $target): array
    {
        $isPage = $target instanceof Page;
        $profileSelect = Select::make('delivery_profile_id')
            ->label(fn (): string => __('delivery_profiles.profile'))
            ->placeholder(fn (): string => __('delivery_profiles.'.($isPage ? 'inherit' : 'none')))
            ->helperText(fn (): string => __('delivery_profiles.'.($isPage ? 'page_help' : 'domain_help')))
            ->options(fn (): array => SaveDeliveryAssignment::profiles($target)->orderBy('name')->get()
                ->mapWithKeys(fn (DeliveryProfile $profile): array => [
                    $profile->id => $profile->is_active ? $profile->name : __('delivery_profiles.inactive_option', ['name' => $profile->name]),
                ])->all())
            ->searchable()
            ->hintAction(Action::make('manageDeliveryProfiles')
                ->label(fn (): string => __('delivery_profiles.manage'))
                ->url(fn (): string => DeliveryProfileResource::getUrl(), shouldOpenInNewTab: true));

        if (! $isPage) {
            return [$profileSelect];
        }

        $variants = fn (): array => $target->deliverableVariants()->get()
            ->mapWithKeys(fn (PageVariant $variant): array => [$variant->id => $variant->label()])->all();

        return [
            $profileSelect,
            Select::make('matched_variant_id')
                ->label(fn (): string => __('delivery_profiles.matched_variant'))
                ->placeholder(fn (): string => __('delivery_profiles.normal_variant'))
                ->helperText(fn (): string => __('delivery_profiles.matched_help'))
                ->options($variants)
                ->searchable(),
            Select::make('fallback_variant_id')
                ->label(fn (): string => __('delivery_profiles.fallback_variant'))
                ->placeholder(fn (): string => __('delivery_profiles.no_fallback_variant'))
                ->helperText(fn (): string => __('delivery_profiles.fallback_variant_help'))
                ->options($variants)
                ->searchable()
                ->live()
                ->afterStateUpdated(function (Set $set, mixed $state): void {
                    if (filled($state)) {
                        $set('fallback_page_id', null);
                    }
                }),
            Select::make('fallback_page_id')
                ->label(fn (): string => __('delivery_profiles.fallback'))
                ->placeholder(fn (): string => __('delivery_profiles.no_fallback'))
                ->helperText(fn (): string => __('delivery_profiles.fallback_help'))
                ->options(fn (): array => SaveDeliveryAssignment::fallbacks($target)->orderBy('path')->get()
                    ->mapWithKeys(fn (Page $page): array => [$page->id => $page->publicPath().' · '.$page->title])
                    ->all())
                ->searchable()
                ->live()
                ->afterStateUpdated(function (Set $set, mixed $state): void {
                    if (filled($state)) {
                        $set('fallback_variant_id', null);
                    }
                }),
        ];
    }
}
