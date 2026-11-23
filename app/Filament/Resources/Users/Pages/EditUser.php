<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\Role;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    /**
     * Prevents the form from deactivating the last active Administrator or
     * removing that role from them, which would lock everyone out.
     */
    protected function beforeSave(): void
    {
        if (! $this->record->isLastActiveAdministrator()) {
            return;
        }

        $message = null;

        if (array_key_exists('is_active', $this->data) && ! $this->data['is_active']) {
            $message = __('users.lockout.last_administrator_deactivate');
        } elseif (array_key_exists('roles', $this->data)) {
            $administratorId = Role::query()->where('name', Role::ADMINISTRATOR)->value('id');

            if (! in_array($administratorId, (array) $this->data['roles'], false)) {
                $message = __('users.lockout.last_administrator_role');
            }
        }

        if ($message === null) {
            return;
        }

        Notification::make()->title($message)->danger()->send();

        $this->halt();
    }
}
