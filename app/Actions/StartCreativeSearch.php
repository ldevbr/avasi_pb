<?php

namespace App\Actions;

use App\Contracts\CreativeLibrary;
use App\Enums\CreativeSearchStatus;
use App\Enums\CreativeSearchType;
use App\Jobs\SearchCreatives;
use App\Models\Context;
use App\Models\Creative;
use App\Models\CreativeSearch;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Records a search in the ad library provider and queues it. Results are
 * catalogued by `CatalogSearchResults` when the provider answers.
 */
class StartCreativeSearch
{
    public function __construct(private CreativeLibrary $library) {}

    /**
     * @param  array{term?: string, search_type?: ?string, country?: string, platform?: ?string, active_only?: bool}  $filters
     */
    public function handle(Context $context, User $user, array $filters): CreativeSearch
    {
        abort_unless($this->library->isConfigured() && $user->can('sync', Creative::class), 403);

        $type = CreativeSearchType::tryFrom((string) ($filters['search_type'] ?? '')) ?? CreativeSearchType::Keyword;

        if ($type === CreativeSearchType::Page) {
            $filters['term'] = self::pageId((string) ($filters['term'] ?? ''))
                ?? throw ValidationException::withMessages(['term' => __('creatives.search.invalid_page')]);
        }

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
            'search_type' => $type,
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

    /**
     * Page id of an advertiser from its Ad Library link
     * (`...?view_all_page_id=123`), its page link with `?id=123`, or the
     * bare id.
     */
    public static function pageId(string $input): ?string
    {
        $input = trim($input);

        if (preg_match('/^\d{5,25}$/D', $input) === 1) {
            return $input;
        }

        if (preg_match('/[?&](?:view_all_page_id|id)=(\d{5,25})\b/', $input, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
