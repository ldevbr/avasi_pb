<?php

namespace App\Notifications\Concerns;

use App\Notifications\Messages\WebPushMessage;

/**
 * Builds the Web Push message of a notification from its database message,
 * so the bell and the push always describe the same event. Which channels
 * are used is decided by AppNotification::via().
 */
trait DeliversWebPush
{
    /**
     * Tag that groups pushes of the same record on the device.
     */
    abstract protected function webPushTag(): string;

    abstract protected function webPushEntityId(): ?int;

    public function toWebPush(object $notifiable): WebPushMessage
    {
        return WebPushMessage::fromDatabaseMessage($this->toDatabase($notifiable), $this->webPushTag(), $this->webPushEntityId());
    }
}
