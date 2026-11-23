<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Roles\Schemas\RoleForm;
use App\Filament\Resources\Roles\Tables\RolesTable;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    /**
     * @var array<int, string>
     */
    protected array $pendingPermissionNames = [];

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->pendingPermissionNames = RoleForm::flattenPermissionGroups($data['permission_groups'] ?? []);

        unset($data['permission_groups']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->syncPermissions($this->pendingPermissionNames);
    }

    protected function getHeaderActions(): array
    {
        return [
            RolesTable::configureDeleteAction(DeleteAction::make()),
        ];
    }
}
