<?php

namespace App\Filament\Admin\Resources\Roles\Schemas;

use App\Models\Role;
use App\Support\PermissionCatalog;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(fn (): string => __('roles.resource.fields.name'))
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled(fn (?Role $record): bool => $record?->isStructural() ?? false),
                Hidden::make('guard_name')
                    ->default('web'),
                ...static::permissionSections(),
            ]);
    }

    /**
     * Permissions are grouped by module (see `PermissionCatalog`) so the
     * administrator can configure access without interpreting raw technical
     * names. Each group renders as its own collapsible section with a
     * checkbox and description per permission.
     *
     * @return array<int, Section>
     */
    protected static function permissionSections(): array
    {
        return collect(PermissionCatalog::groups())
            ->map(function (array $group, string $slug): Section {
                $permissions = collect($group['permissions']);

                return Section::make($group['label'])
                    ->collapsible()
                    ->visible(fn (): bool => auth()->user()?->can('roles.manage-permissions') ?? false)
                    ->schema([
                        CheckboxList::make("permission_groups.{$slug}")
                            ->label('')
                            ->options($permissions->map(fn (array $permission): string => $permission['label'])->all())
                            ->descriptions($permissions->map(fn (array $permission): string => $permission['description'])->all())
                            ->columns(2)
                            ->searchable()
                            ->bulkToggleable()
                            ->default([])
                            ->afterStateHydrated(function (CheckboxList $component, ?Model $record) use ($permissions): void {
                                $component->state(
                                    $record instanceof Role
                                        ? $record->permissions()->whereIn('name', $permissions->keys())->pluck('name')->all()
                                        : []
                                );
                            }),
                    ]);
            })
            ->values()
            ->all();
    }

    /**
     * Flattens the grouped `permission_groups` form data into a single list
     * of permission names, for `Role::syncPermissions()`.
     *
     * @param  array<string, array<int, string>>  $permissionGroups
     * @return array<int, string>
     */
    public static function flattenPermissionGroups(array $permissionGroups): array
    {
        return Collection::make($permissionGroups)
            ->flatten()
            ->unique()
            ->values()
            ->all();
    }
}
