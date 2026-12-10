<?php

namespace App\Actions;

use App\Enums\PageVersionStatus;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Puts the draft of a variant on the air. The version that was published
 * goes to the history (archived); a pending schedule is cancelled. The
 * previous version keeps being served until this transaction commits.
 */
class PublishVersion
{
    public function handle(PageVariant $variant, ?User $actor = null, ?string $note = null): PageVersion
    {
        $version = DB::transaction(function () use ($variant, $actor, $note): PageVersion {
            $draft = $variant->versions()->where('status', PageVersionStatus::Draft)->lockForUpdate()->first()
                ?? throw new InvalidArgumentException('There is no draft to publish.');

            $variant->versions()->where('status', PageVersionStatus::Published)->update(['status' => PageVersionStatus::Archived]);
            $variant->versions()->where('status', PageVersionStatus::Scheduled)->delete();

            $draft->update([
                'status' => PageVersionStatus::Published,
                'published_at' => now(),
                'note' => filled($note) ? trim($note) : null,
                'created_by' => $actor?->getKey() ?? $draft->created_by,
            ]);

            return $draft;
        });

        $variant->unsetRelation('draftVersion')->unsetRelation('publishedVersion');

        activity('page')->causedBy($actor)->performedOn($variant->page)->event('published')
            ->withProperties(['variant' => $variant->key, 'version' => $version->id])->log('published');

        return $version;
    }
}
