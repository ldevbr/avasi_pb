<?php

namespace App\Notifications;

use App\Filament\Resources\Leads\LeadResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * A lead event sent to the account owners. Subclasses pick type and texts.
 */
abstract class LeadNotification extends AppNotification
{
    public function __construct(
        public readonly int $leadId,
        public readonly string $formName,
        public readonly string $leadLabel,
    ) {}

    abstract protected function textKey(): string;

    abstract protected function iconColor(): string;

    protected function title(): string
    {
        return __('notifications.lead.'.$this->textKey().'.title', ['form' => $this->formName]);
    }

    protected function body(): string
    {
        return __('notifications.lead.'.$this->textKey().'.body', ['lead' => $this->leadLabel, 'form' => $this->formName]);
    }

    protected function webPushEntityId(): ?int
    {
        return $this->leadId;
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
                ->icon('heroicon-o-inbox-arrow-down')
                ->iconColor($this->iconColor())
                ->actions([Action::make('view')->label(__('notifications.lead.view'))->url(LeadResource::getUrl('index', panel: 'painel'))->markAsRead()])
                ->getDatabaseMessage(),
            'event' => static::type(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->newMailMessage()->subject($this->title())->line($this->body())
            ->action(__('notifications.lead.view'), LeadResource::getUrl('index', panel: 'painel'));
    }
}
