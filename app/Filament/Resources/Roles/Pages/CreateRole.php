<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Roles\Schemas\RoleForm;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    /**
     * @var array<int, string>
     */
    protected array $pendingPermissionNames = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->pendingPermissionNames = RoleForm::flattenPermissionGroups($data['permission_groups'] ?? []);

        unset($data['permission_groups']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->syncPermissions($this->pendingPermissionNames);
    }
}
