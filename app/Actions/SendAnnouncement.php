<?php

namespace App\Actions;

use App\Enums\AnnouncementAudience;
use App\Jobs\DeliverAnnouncement;
use App\Models\Announcement;
use App\Models\User;
use App\Support\NotificationCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SendAnnouncement
{
    /**
     * Records the announcement and its recipients (distinct, active users,
     * resolved now) and queues the delivery after the transaction commits.
     *
     * @param  list<int|string>  $audienceIds
     * @param  list<string>  $channels
     */
    public function handle(User $sender, string $title, string $body, AnnouncementAudience $audience, array $audienceIds, array $channels): Announcement
    {
        if ($channels === [] || array_diff($channels, NotificationCatalog::CHANNELS) !== []) {
            throw new InvalidArgumentException('Invalid announcement channels.');
        }

        $channels = array_values(array_unique($channels));
        $audienceIds = $audience === AnnouncementAudience::All ? [] : array_values(array_unique($audienceIds));

        return DB::transaction(function () use ($sender, $title, $body, $audience, $audienceIds, $channels): Announcement {
            $announcement = Announcement::create([
                'title' => $title,
                'body' => Str::sanitizeHtml($body),
                'audience_type' => $audience,
                'audience_ids' => $audience === AnnouncementAudience::All ? null : $audienceIds,
                'channels' => $channels,
                'sent_by' => $sender->getKey(),
                'sent_at' => Carbon::now(),
            ]);

            $userIds = $this->recipientQuery($audience, $audienceIds)->pluck('users.id');
            $now = Carbon::now();

            foreach ($userIds->chunk(500) as $chunk) {
                $announcement->recipients()->insert($chunk->map(fn (int $id): array => [
                    'announcement_id' => $announcement->getKey(),
                    'user_id' => $id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all());
            }

            $announcement->update(['recipients_count' => $userIds->count()]);

            activity('announcement')->causedBy($sender)->performedOn($announcement)->event('sent')
                ->withProperties([
                    'title' => $title,
                    'audience' => $audience->value,
                    'channels' => $channels,
                    'recipients' => $userIds->count(),
                ])->log('sent');

            if ($userIds->isNotEmpty()) {
                DeliverAnnouncement::dispatch($announcement->getKey())->onQueue('notifications')->afterCommit();
            }

            return $announcement;
        });
    }

    /**
     * @param  list<int|string>  $audienceIds
     * @return Builder<User>
     */
    private function recipientQuery(AnnouncementAudience $audience, array $audienceIds): Builder
    {
        $query = User::query()->where('users.is_active', true);

        return match ($audience) {
            AnnouncementAudience::All => $query,
            AnnouncementAudience::Users => $query->whereIn('users.id', $audienceIds),
            AnnouncementAudience::Roles => $query->whereHas('roles', fn (Builder $roles) => $roles->whereIn('roles.id', $audienceIds)),
        };
    }
}
