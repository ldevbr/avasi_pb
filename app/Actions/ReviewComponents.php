<?php

namespace App\Actions;

use App\Enums\ComponentReviewStatus;
use App\Models\ComponentReview;
use App\Models\User;
use App\PageBuilder\ComponentRegistry;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Approves, rejects or sends back to pending components in review (admin
 * panel). Only components whose files are in review can be decided; the
 * decision is per environment and takes effect in the store immediately.
 */
class ReviewComponents
{
    public function __construct(private readonly ComponentRegistry $registry) {}

    /**
     * @param  list<string>  $keys
     * @return int how many components changed
     */
    public function handle(array $keys, ComponentReviewStatus $status, User $reviewer): int
    {
        $keys = array_values(array_unique($keys));

        foreach ($keys as $key) {
            if (! ($this->registry->findIncludingReview($key)?->isInReview() ?? false)) {
                throw new InvalidArgumentException("Component [{$key}] is not in review.");
            }
        }

        DB::transaction(function () use ($keys, $status, $reviewer): void {
            foreach (array_chunk($keys, 500) as $chunk) {
                if ($status === ComponentReviewStatus::Pending) {
                    ComponentReview::query()->whereIn('component', $chunk)->delete();

                    continue;
                }

                $now = now();
                ComponentReview::query()->upsert(
                    array_map(fn (string $key): array => [
                        'component' => $key,
                        'status' => $status->value,
                        'reviewed_by' => $reviewer->getKey(),
                        'reviewed_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ], $chunk),
                    ['component'],
                    ['status', 'reviewed_by', 'reviewed_at', 'updated_at'],
                );
            }
        });

        Cache::forget(ComponentReview::CACHE_KEY);

        return count($keys);
    }
}
