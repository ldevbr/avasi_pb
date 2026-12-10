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
 * creatives are never duplicated and discarded ones never come back.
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

            $exists = Creative::withoutGlobalScope(Creative::ACCOUNT_SCOPE)
                ->where('account_id', $search->account_id)
                ->where('source', CreativeSource::LibraryProvider)
                ->where('external_id', $externalId)
                ->exists();

            if ($exists) {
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
