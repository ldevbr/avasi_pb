<?php

namespace App\Actions;

use App\Enums\CreativeOwner;
use App\Enums\CreativeSearchStatus;
use App\Enums\CreativeSource;
use App\Models\Creative;
use App\Models\CreativeSearch;
use Illuminate\Validation\ValidationException;

/**
 * Catalogues provider results in the search's context. A result already
 * known in the account (any context, discarded included) is only counted:
 * creatives are never duplicated and discarded ones never come back. Its
 * image and video links are refreshed: provider links expire within days.
 */
class CatalogSearchResults
{
    /**
     * @param  list<array<string, mixed>>  $results
     */
    public function handle(CreativeSearch $search, array $results): CreativeSearch
    {
        $new = 0;
        $known = 0;
        $seen = [];

        foreach ($results as $result) {
            $externalId = trim((string) ($result['external_id'] ?? ''));

            if ($externalId === '' || isset($seen[$externalId])) {
                continue;
            }

            $seen[$externalId] = true;
            $mediaLinks = array_filter([
                'image_url' => CreativeData::mediaUrl($result['image_url'] ?? null),
                'video_url' => CreativeData::mediaUrl($result['video_url'] ?? null),
            ]);

            $knownId = Creative::withoutGlobalScope(Creative::ACCOUNT_SCOPE)
                ->where('account_id', $search->account_id)
                ->where('source', CreativeSource::LibraryProvider)
                ->where('external_id', $externalId)
                ->value('id');

            if ($knownId !== null) {
                if ($mediaLinks !== []) {
                    Creative::withoutGlobalScope(Creative::ACCOUNT_SCOPE)->whereKey($knownId)->update($mediaLinks);
                }

                $known++;

                continue;
            }

            try {
                $content = CreativeData::content(['external_id' => $externalId] + $result);
            } catch (ValidationException) {
                continue;
            }

            $creative = new Creative([
                ...$content,
                ...$mediaLinks,
                'context_id' => $search->context_id,
                'creative_search_id' => $search->id,
                'source' => CreativeSource::LibraryProvider,
                'owner' => CreativeOwner::Competitor,
            ]);
            $creative->account_id = $search->account_id;
            $creative->save();
            $new++;
        }

        $search->update([
            'status' => CreativeSearchStatus::Completed,
            'new_count' => $new,
            'known_count' => $known,
            'completed_at' => now(),
        ]);

        return $search;
    }
}
