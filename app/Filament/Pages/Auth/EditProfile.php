<?php

namespace App\Filament\Pages\Auth;

use App\Models\NotificationPreference;
use App\Models\User;
use App\Support\NotificationCatalog;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use SensitiveParameter;

/**
 * Profile page: name, e-mail, password, avatar, optional authenticator-app
 * MFA (native section) and per-type notification channel preferences.
 */
class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            $this->getEmailFormComponent(),
            $this->getAvatarFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
            $this->getCurrentPasswordFormComponent(),
            $this->getNotificationsFormComponent(),
        ]);
    }

    protected function getAvatarFormComponent(): Component
    {
        return FileUpload::make('avatar_path')
            ->label(__('profile.avatar'))
            ->avatar()
            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/gif'])
            ->disk('s3-public')
            ->directory('avatars')
            ->visibility('public')
            ->maxSize(2048);
    }

    protected function getNotificationsFormComponent(): Component
    {
        $sections = [];

        foreach (NotificationCatalog::types() as $type => $definition) {
            $toggles = [];

            foreach ($definition['channels'] as $channel) {
                $toggles[] = Toggle::make('notifications.'.$this->typeKey($type).'.'.$channel)
                    ->label(NotificationCatalog::channelLabel($channel))
                    ->helperText($channel === 'webpush' ? __('profile.notifications.webpush_hint') : null)
                    ->inline(false);
            }

            $sections[] = Section::make($definition['label'])
                ->description($definition['description'])
                ->columns(3)
                ->compact()
                ->schema($toggles);
        }

        return Section::make(__('profile.notifications.title'))
            ->description(__('profile.notifications.description'))
            ->key('notifications')
            ->schema($sections);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var User $user */
        $user = $this->getUser();
        $notifications = [];

        foreach (NotificationCatalog::types() as $type => $definition) {
            $overrides = $user->notificationPreferences()->where('type', $type)->pluck('enabled', 'channel');

            foreach ($definition['channels'] as $channel) {
                $notifications[$this->typeKey($type)][$channel] = (bool) ($overrides[$channel] ?? in_array($channel, $definition['defaults'], true));
            }
        }

        return [...$data, 'notifications' => $notifications];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, #[SensitiveParameter] array $data): Model
    {
        $notifications = $data['notifications'] ?? [];
        unset($data['notifications']);

        $record = parent::handleRecordUpdate($record, $data);

        foreach (NotificationCatalog::types() as $type => $definition) {
            foreach ($definition['channels'] as $channel) {
                if (! isset($notifications[$this->typeKey($type)][$channel])) {
                    continue;
                }

                NotificationPreference::query()->updateOrCreate(
                    ['user_id' => $record->getKey(), 'type' => $type, 'channel' => $channel],
                    ['enabled' => (bool) $notifications[$this->typeKey($type)][$channel]],
                );
            }
        }

        return $record;
    }

    /**
     * Catalog types contain dots, which are not valid inside a form state path.
     */
    private function typeKey(string $type): string
    {
        return str_replace('.', '_', $type);
    }
}
