<?php

namespace App\Notifications;

use App\Filament\Resources\Sites\Pages\ManageSiteDomains;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * A change in the DNS state of a custom domain, sent to the account owners.
 * Subclasses pick the catalog type, texts and icon.
 */
abstract class DomainNotification extends AppNotification
{
    public function __construct(
        public readonly int $siteId,
        public readonly string $hostname,
        public readonly string $siteName,
    ) {}

    /**
     * Key under `notifications.domain` holding `title` and `body`.
     */
    abstract protected function textKey(): string;

    abstract protected function icon(): string;

    abstract protected function iconColor(): string;

    protected function title(): string
    {
        return __('notifications.domain.'.$this->textKey().'.title');
    }

    protected function body(): string
    {
        return __('notifications.domain.'.$this->textKey().'.body', ['hostname' => $this->hostname, 'site' => $this->siteName]);
    }

    protected function webPushEntityId(): ?int
    {
        return $this->siteId;
    }

    private function url(): string
    {
        return ManageSiteDomains::getUrl(['record' => $this->siteId], panel: 'painel');
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            ...FilamentNotification::make()
                ->title($this->title())
                ->body($this->body())
                ->icon($this->icon())
                ->iconColor($this->iconColor())
                ->actions([
                    Action::make('view')->label(__('notifications.domain.view'))->url($this->url())->markAsRead(),
                ])
                ->getDatabaseMessage(),
            'event' => static::type(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->newMailMessage()
            ->subject($this->title())
            ->line($this->body())
            ->action(__('notifications.domain.view'), $this->url());
    }
}
