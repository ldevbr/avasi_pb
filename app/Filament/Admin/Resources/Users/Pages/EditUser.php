<?php

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Filament\Admin\Resources\Users\UserResource;
use App\Models\Role;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    /**
     * Prevents the form from deactivating the user themselves or the last active
     * Administrator, and from removing that role from the latter.
     */
    protected function beforeSave(): void
    {
        $message = null;

        if (array_key_exists('is_active', $this->data) && ! $this->data['is_active'] && $this->record->is_active) {
            $reason = $this->record->deactivationBlockReason(Auth::user());
            $message = $reason === null ? null : __($reason);
        }

        if ($message === null && $this->record->isLastActiveAdministrator() && array_key_exists('roles', $this->data)) {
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
