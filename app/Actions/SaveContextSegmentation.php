<?php

namespace App\Actions;

use App\Models\Context;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Saves the fixed segmentation of a context. Empty values inherit the
 * parent's.
 */
class SaveContextSegmentation
{
    /**
     * @param  array{niche?: ?string, ticket?: ?string, country?: ?string, platforms?: ?array<int, string>, awareness?: ?string}  $data
     */
    public function handle(Context $context, array $data): Context
    {
        $data['country'] = filled($data['country'] ?? null) ? mb_strtoupper(trim((string) $data['country'])) : null;
        $data['niche'] = filled($data['niche'] ?? null) ? trim((string) $data['niche']) : null;
        $data['platforms'] = array_values(array_unique(array_filter($data['platforms'] ?? []))) ?: null;

        $valid = Validator::make($data, [
            'niche' => ['nullable', 'string', 'max:120'],
            'ticket' => ['nullable', Rule::in(Context::TICKETS)],
            'country' => ['nullable', 'string', 'size:2', 'alpha'],
            'platforms' => ['nullable', 'array'],
            'platforms.*' => [Rule::in(Context::PLATFORMS)],
            'awareness' => ['nullable', Rule::in(Context::AWARENESS)],
        ])->validate();

        $context->update([
            'niche' => $valid['niche'] ?? null,
            'ticket' => $valid['ticket'] ?? null,
            'country' => $valid['country'] ?? null,
            'platforms' => $valid['platforms'] ?? null,
            'awareness' => $valid['awareness'] ?? null,
        ]);

        return $context;
    }
}
