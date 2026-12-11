<?php

namespace App\Filament\Resources\Sites\Tables;

use App\Actions\AddCustomDomain;
use App\Actions\MakeDomainPrimary;
use App\Actions\RemoveDomain;
use App\Actions\SaveDeliveryAssignment;
use App\Actions\VerifyDomain;
use App\Enums\DomainKind;
use App\Enums\DomainRole;
use App\Enums\DomainStatus;
use App\Filament\Forms\DeliveryAssignmentFields;
use App\Models\DeliveryProfile;
use App\Models\Domain;
use App\Models\Site;
use App\Support\PlatformHosts;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;

/**
 * Domains of one site: the temporary subdomain plus the customer's own
 * domains, with DNS instructions, verification, primary and removal.
 */
class SiteDomainsTable
{
    public static function configure(Table $table, Site $site): Table
    {
        return $table
            ->recordTitleAttribute('hostname')
            ->defaultSort('created_at')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('deliveryProfile'))
            ->paginated(false)
            ->columns([
                TextColumn::make('hostname')
                    ->label(fn (): string => __('domains.fields.hostname'))
                    ->description(fn (Domain $record): string => $record->kind->label())
                    ->copyable()
                    ->url(fn (Domain $record): ?string => $record->isActive() ? $record->url() : null, shouldOpenInNewTab: true),
                TextColumn::make('role')
                    ->label(fn (): string => __('domains.fields.role'))
                    ->badge()
                    ->formatStateUsing(fn (DomainRole $state): string => $state->label())
                    ->color(fn (DomainRole $state): string => $state->color()),
                TextColumn::make('status')
                    ->label(fn (): string => __('domains.fields.status'))
                    ->badge()
                    ->formatStateUsing(fn (DomainStatus $state): string => $state->label())
                    ->color(fn (DomainStatus $state): string => $state->color())
                    ->tooltip(fn (Domain $record): ?string => $record->last_error ? __('domains.errors.'.$record->last_error) : null),
                TextColumn::make('deliveryProfile.name')
                    ->label(fn (): string => __('delivery_profiles.profile'))
                    ->visible(fn (): bool => Gate::allows('viewAny', DeliveryProfile::class))
                    ->badge()
                    ->placeholder(fn (): string => __('delivery_profiles.none')),
                TextColumn::make('verified_at')
                    ->label(fn (): string => __('domains.fields.verified_at'))
                    ->dateTime(fn (): string => __('common.datetime_format'))
                    ->placeholder(fn (): string => __('common.none')),
            ])
            ->headerActions([
                self::addAction($site),
            ])
            ->recordActions([
                self::deliveryAction(),
                self::verifyAction(),
                self::makePrimaryAction(),
                self::removeAction(),
            ]);
    }

    /**
     * DNS instructions shown when adding a domain.
     */
    public static function dnsInstructions(): string
    {
        $target = PlatformHosts::cnameTarget();
        $ips = PlatformHosts::acceptedIps();

        return implode(' ', [
            __('domains.instructions.cname', ['target' => $target]),
            $ips === []
                ? __('domains.instructions.apex', ['target' => $target])
                : __('domains.instructions.apex_ips', ['target' => $target, 'ips' => implode(', ', $ips)]),
            __('domains.instructions.then'),
        ]);
    }

    private static function addAction(Site $site): Action
    {
        return Action::make('addDomain')
            ->label(fn (): string => __('domains.actions.add'))
            ->icon(Heroicon::OutlinedPlus)
            ->authorize('create', Domain::class)
            ->modalHeading(fn (): string => __('domains.actions.add'))
            ->modalDescription(fn (): string => self::dnsInstructions())
            ->modalSubmitActionLabel(fn (): string => __('domains.actions.add_submit'))
            ->schema([
                TextInput::make('hostname')
                    ->label(fn (): string => __('domains.fields.hostname'))
                    ->placeholder(fn (): string => __('domains.placeholders.hostname'))
                    ->required()
                    ->maxLength(253)
                    ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                        $reason = AddCustomDomain::rejectionReason((string) $value);

                        if ($reason !== null) {
                            $fail(__($reason));
                        }
                    }),
                Select::make('role')
                    ->label(fn (): string => __('domains.fields.role'))
                    ->helperText(fn (): string => __('domains.role_helper'))
                    ->options(fn (): array => [
                        DomainRole::Alias->value => DomainRole::Alias->label(),
                        DomainRole::Redirect->value => DomainRole::Redirect->label(),
                    ])
                    ->default(DomainRole::Alias->value)
                    ->selectablePlaceholder(false)
                    ->required(),
            ])
            ->action(function (array $data) use ($site): void {
                app(AddCustomDomain::class)->handle($site, $data['hostname'], DomainRole::from($data['role']));

                Notification::make()
                    ->title(__('domains.notifications.added'))
                    ->body(__('domains.notifications.added_body'))
                    ->success()
                    ->send();
            });
    }

    private static function deliveryAction(): Action
    {
        return Action::make('editDelivery')
            ->label(fn (): string => __('delivery_profiles.edit_domain'))
            ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
            ->color('gray')
            ->authorize(fn (Domain $record): bool => Gate::allows('update', $record) && Gate::allows('viewAny', DeliveryProfile::class))
            ->visible(fn (Domain $record): bool => $record->role !== DomainRole::Redirect)
            ->modalHeading(fn (): string => __('delivery_profiles.edit_domain'))
            ->modalDescription(fn (Domain $record): string => $record->hostname)
            ->fillForm(fn (Domain $record): array => $record->only(['delivery_profile_id']))
            ->schema(fn (Domain $record): array => DeliveryAssignmentFields::for($record))
            ->action(function (Domain $record, array $data): void {
                app(SaveDeliveryAssignment::class)->handle($record, $data['delivery_profile_id'] ?? null);

                Notification::make()->title(__('delivery_profiles.assignment_saved'))->success()->send();
            });
    }

    private static function verifyAction(): Action
    {
        return Action::make('verify')
            ->label(fn (): string => __('domains.actions.verify'))
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('gray')
            ->authorize('update')
            ->visible(fn (Domain $record): bool => $record->kind === DomainKind::Custom)
            ->action(function (Domain $record): void {
                $domain = app(VerifyDomain::class)->handle($record);

                if ($domain->status === DomainStatus::Failing) {
                    Notification::make()
                        ->title(__('domains.notifications.still_failing'))
                        ->body(self::dnsInstructions())
                        ->danger()
                        ->send();

                    return;
                }

                Notification::make()->title(__('domains.notifications.verified'))->success()->send();
            });
    }

    private static function makePrimaryAction(): Action
    {
        return Action::make('makePrimary')
            ->label(fn (): string => __('domains.actions.make_primary'))
            ->icon(Heroicon::OutlinedStar)
            ->color('gray')
            ->authorize('update')
            ->visible(fn (Domain $record): bool => ! $record->isPrimary() && $record->isActive())
            ->requiresConfirmation()
            ->modalHeading(fn (): string => __('domains.actions.make_primary_heading'))
            ->modalDescription(fn (): string => __('domains.actions.make_primary_description'))
            ->action(function (Domain $record): void {
                app(MakeDomainPrimary::class)->handle($record);

                Notification::make()->title(__('domains.notifications.made_primary'))->success()->send();
            });
    }

    private static function removeAction(): Action
    {
        return Action::make('remove')
            ->label(fn (): string => __('domains.actions.remove'))
            ->icon(Heroicon::OutlinedTrash)
            ->color('danger')
            ->authorize('delete')
            ->visible(fn (Domain $record): bool => $record->kind === DomainKind::Custom)
            ->requiresConfirmation()
            ->modalHeading(fn (): string => __('domains.actions.remove_heading'))
            ->modalDescription(fn (): string => __('domains.actions.remove_description'))
            ->action(function (Domain $record): void {
                app(RemoveDomain::class)->handle($record);

                Notification::make()->title(__('domains.notifications.removed'))->success()->send();
            });
    }
}
