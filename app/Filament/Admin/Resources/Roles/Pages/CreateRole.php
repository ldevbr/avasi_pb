<?php

namespace App\Filament\Admin\Resources\Roles\Pages;

use App\Filament\Admin\Resources\Roles\RoleResource;
use App\Filament\Admin\Resources\Roles\Schemas\RoleForm;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    /**
     * @var array<int, string>|null
     */
    protected ?array $pendingPermissionNames = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->pendingPermissionNames = array_key_exists('permission_groups', $data)
            ? RoleForm::flattenPermissionGroups($data['permission_groups'])
            : null;

        unset($data['permission_groups']);

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->pendingPermissionNames !== null) {
            $this->record->syncPermissions($this->pendingPermissionNames);
        }
    }
}
