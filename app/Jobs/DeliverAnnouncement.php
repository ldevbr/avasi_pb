<?php

namespace App\Jobs;

use App\Models\Announcement;
use App\Models\User;
use App\Notifications\AnnouncementPublished;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

/**
 * Notifies the recorded recipients of an announcement in chunks of 200.
 */
class DeliverAnnouncement implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public readonly int $announcementId) {}

    public function handle(): void
    {
        $announcement = Announcement::find($this->announcementId);

        if ($announcement === null) {
            return;
        }

        $notification = new AnnouncementPublished(
            $announcement->getKey(),
            $announcement->title,
            $announcement->body,
            $announcement->channels,
        );

        User::query()
            ->where('is_active', true)
            ->whereIn('id', $announcement->recipients()->select('user_id'))
            ->chunkById(200, function ($users) use ($notification): void {
                Notification::send($users, $notification);
            });
    }
}
