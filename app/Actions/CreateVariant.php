<?php

namespace App\Actions;

use App\Enums\PageVariantStatus;
use App\Enums\PageVersionStatus;
use App\Models\Page;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Adds a variant (next letter) to a page, with a draft copied from
 * `$source` or empty. It starts with weight 0, so traffic only reaches it
 * once the weights are changed.
 */
class CreateVariant
{
    public function handle(Page $page, ?PageVariant $source = null, ?string $name = null, ?User $actor = null): PageVariant
    {
        return DB::transaction(function () use ($page, $source, $name, $actor): PageVariant {
            $used = $page->variants()->lockForUpdate()->pluck('key')->all();
            $key = collect(range('A', 'Z'))->first(fn (string $letter): bool => ! in_array($letter, $used, true))
                ?? throw new InvalidArgumentException('A page has at most 26 variants.');

            $variant = new PageVariant([
                'key' => $key,
                'name' => filled($name) ? mb_substr(trim($name), 0, 80) : null,
                'weight' => 0,
                'status' => PageVariantStatus::Active,
            ]);
            $variant->account_id = $page->account_id;
            $page->variants()->save($variant);

            $draft = new PageVersion([
                'status' => PageVersionStatus::Draft,
                'blocks' => $source?->workingBlocks() ?? [],
                'created_by' => $actor?->getKey(),
            ]);
            $draft->account_id = $page->account_id;
            $variant->versions()->save($draft);

            return $variant;
        });
    }
}
