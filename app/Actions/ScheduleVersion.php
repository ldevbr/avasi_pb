<?php

namespace App\Actions;

use App\Enums\PageVersionStatus;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

/**
 * Schedules the current draft: a snapshot waits for `$at` and is published
 * by `PublishScheduledVersions`. The draft stays editable; a new schedule
 * replaces the previous one.
 */
class ScheduleVersion
{
    public function handle(PageVariant $variant, CarbonInterface $at, ?User $actor = null, ?string $note = null): PageVersion
    {
        if (! $at->isFuture()) {
            throw ValidationException::withMessages(['scheduled_for' => __('pages.validation.schedule_future')]);
        }

        $version = DB::transaction(function () use ($variant, $at, $actor, $note): PageVersion {
            $draft = $variant->versions()->where('status', PageVersionStatus::Draft)->lockForUpdate()->first()
                ?? throw new InvalidArgumentException('There is no draft to schedule.');

            $variant->versions()->where('status', PageVersionStatus::Scheduled)->delete();

            $scheduled = new PageVersion([
                'status' => PageVersionStatus::Scheduled,
                'blocks' => $draft->blocks,
                'scheduled_for' => $at,
                'note' => filled($note) ? trim($note) : null,
                'created_by' => $actor?->getKey(),
            ]);
            $scheduled->account_id = $variant->account_id;
            $variant->versions()->save($scheduled);

            return $scheduled;
        });

        activity('page')->causedBy($actor)->performedOn($variant->page)->event('scheduled')
            ->withProperties(['variant' => $variant->key, 'at' => $at->toIso8601String()])->log('scheduled');

        return $version;
    }
}
