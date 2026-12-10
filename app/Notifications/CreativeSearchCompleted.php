<?php

namespace App\Notifications;

use App\Filament\Resources\Contexts\ContextResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * A creative search finished; sent to whoever started it.
 */
class CreativeSearchCompleted extends AppNotification
{
    public function __construct(
        public readonly int $searchId,
        public readonly int $contextId,
        public readonly string $term,
        public readonly int $newCount,
        public readonly int $knownCount,
    ) {}

    public static function type(): string
    {
        return 'creatives.search_completed';
    }

    private function title(): string
    {
        return __('notifications.creatives.search_completed.title', ['term' => $this->term]);
    }

    private function body(): string
    {
        return __('notifications.creatives.search_completed.body', ['new' => $this->newCount, 'known' => $this->knownCount]);
    }

    private function url(): string
    {
        return ContextResource::getUrl('creatives', ['record' => $this->contextId, 'activeTab' => 'new'], panel: 'painel');
    }

    protected function webPushEntityId(): ?int
    {
        return $this->searchId;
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
                ->icon('heroicon-o-megaphone')
                ->iconColor('success')
                ->actions([Action::make('view')->label(__('notifications.creatives.view'))->url($this->url())->markAsRead()])
                ->getDatabaseMessage(),
            'event' => static::type(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->newMailMessage()->subject($this->title())->line($this->body())
            ->action(__('notifications.creatives.view'), $this->url());
    }
}
