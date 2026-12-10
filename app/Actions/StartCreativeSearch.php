<?php

namespace App\Actions;

use App\Contracts\CreativeLibrary;
use App\Enums\CreativeSearchStatus;
use App\Jobs\SearchCreatives;
use App\Models\Context;
use App\Models\Creative;
use App\Models\CreativeSearch;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Records a search in the ad library provider and queues it. Results are
 * catalogued by `CatalogSearchResults` when the provider answers.
 */
class StartCreativeSearch
{
    public function __construct(private CreativeLibrary $library) {}

    /**
     * @param  array{term?: string, country?: string, platform?: ?string, active_only?: bool}  $filters
     */
    public function handle(Context $context, User $user, array $filters): CreativeSearch
    {
        abort_unless($this->library->isConfigured() && $user->can('sync', Creative::class), 403);

        $valid = Validator::make($filters, [
            'term' => ['required', 'string', 'min:2', 'max:120'],
            'country' => ['required', 'string', 'size:2', 'alpha'],
            'platform' => ['nullable', Rule::in(Creative::PLATFORMS)],
            'active_only' => ['boolean'],
        ])->validate();

        $search = new CreativeSearch([
            'context_id' => $context->id,
            'user_id' => $user->id,
            'term' => trim($valid['term']),
            'country' => mb_strtoupper($valid['country']),
            'platform' => $valid['platform'] ?? null,
            'active_only' => (bool) ($valid['active_only'] ?? true),
            'status' => CreativeSearchStatus::Running,
        ]);
        $search->account_id = $context->account_id;
        $search->save();

        SearchCreatives::dispatch($search->id);

        return $search;
    }
}
