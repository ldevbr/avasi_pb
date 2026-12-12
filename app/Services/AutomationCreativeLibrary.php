<?php

namespace App\Services;

use App\Actions\QueueAutomationTask;
use App\Contracts\CreativeLibrary;
use App\Contracts\QueuesCreativeSearches;
use App\Models\CreativeSearch;
use App\Support\AutomationTypes;
use LogicException;

/**
 * Ad library searches run by the automation service, which scrapes the Meta
 * Ad Library and answers through the callback.
 */
class AutomationCreativeLibrary implements CreativeLibrary, QueuesCreativeSearches
{
    /**
     * Ads asked per search; the service stops earlier when the library ends.
     */
    public const int RESULT_LIMIT = 100;

    public function __construct(
        private readonly AutomationClient $client,
        private readonly QueueAutomationTask $queueTask,
    ) {}

    public function isConfigured(): bool
    {
        return $this->client->isConfigured();
    }

    public function search(string $term, string $country, ?string $platform, bool $activeOnly): array
    {
        throw new LogicException('Automation searches answer later: use request().');
    }

    public function request(CreativeSearch $search): void
    {
        $this->queueTask->handle($search->account_id, AutomationTypes::ADS_LIBRARY_SEARCH, [
            'search_type' => $search->search_type->value,
            'term' => $search->term,
            'country' => $search->country,
            'platform' => $search->platform,
            'active_only' => $search->active_only,
            'limit' => self::RESULT_LIMIT,
        ], $search);
    }
}
