<?php

namespace App\Filament\Admin\Resources\Roles\Pages;

use App\Filament\Admin\Resources\Roles\RoleResource;
use App\Filament\Admin\Resources\Roles\Schemas\RoleForm;
use App\Filament\Admin\Resources\Roles\Tables\RolesTable;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    /**
     * @var array<int, string>|null
     */
    protected ?array $pendingPermissionNames = null;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($this->record->isStructural()) {
            unset($data['name']);
        }

        $this->pendingPermissionNames = array_key_exists('permission_groups', $data)
            ? RoleForm::flattenPermissionGroups($data['permission_groups'])
            : null;

        unset($data['permission_groups']);

        return $data;
    }

    protected function afterSave(): void
    {
        if ($this->pendingPermissionNames !== null) {
            $this->record->syncPermissions($this->pendingPermissionNames);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            RolesTable::configureDeleteAction(DeleteAction::make()),
        ];
    }
}
