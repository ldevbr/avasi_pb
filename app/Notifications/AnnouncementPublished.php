<?php

namespace App\Notifications;

use App\Filament\Resources\Announcements\Pages\ViewAnnouncement;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class AnnouncementPublished extends AppNotification
{
    /**
     * @param  list<string>  $channels
     */
    public function __construct(
        public readonly int $announcementId,
        public readonly string $title,
        public readonly string $body,
        public readonly array $channels,
    ) {}

    public static function type(): string
    {
        return 'announcement';
    }

    /**
     * @return list<string>
     */
    public function allowedChannels(): array
    {
        return $this->channels;
    }

    protected function webPushEntityId(): ?int
    {
        return $this->announcementId;
    }

    private function url(): string
    {
        return ViewAnnouncement::getUrl(['record' => $this->announcementId], panel: 'painel');
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            ...FilamentNotification::make()
                ->title($this->title)
                ->body(Str::limit(trim(strip_tags(str_replace('<', ' <', $this->body))), 140))
                ->icon('heroicon-o-megaphone')
                ->iconColor('info')
                ->actions([
                    Action::make('view')->label(__('announcements.notification.view'))->url($this->url())->markAsRead(),
                ])
                ->getDatabaseMessage(),
            'event' => 'announcement',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->newMailMessage()
            ->subject($this->title)
            ->line(new HtmlString(Str::sanitizeHtml($this->body)))
            ->action(__('announcements.notification.view'), $this->url());
    }
}
