<?php

namespace App\Contracts;

use App\Models\CreativeSearch;

/**
 * A creative library that answers later: the search is handed over now and
 * catalogued when the answer arrives (see AdsLibrarySearchHandler).
 */
interface QueuesCreativeSearches
{
    public function request(CreativeSearch $search): void;
}
