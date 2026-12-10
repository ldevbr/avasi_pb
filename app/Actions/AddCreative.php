<?php

namespace App\Actions;

use App\Enums\CreativeOwner;
use App\Enums\CreativeSource;
use App\Models\Context;
use App\Models\Creative;
use Illuminate\Validation\ValidationException;

/**
 * Adds a creative by hand (a pasted link) to a context.
 */
class AddCreative
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Context $context, array $data): Creative
    {
        $content = CreativeData::content($data);
        $classification = CreativeData::classification(['owner' => $data['owner'] ?? CreativeOwner::Competitor->value] + $data);

        if ($content['external_id'] !== null && Creative::query()->where('source', CreativeSource::Manual)->where('external_id', $content['external_id'])->exists()) {
            throw ValidationException::withMessages(['external_id' => __('creatives.validation.duplicate')]);
        }

        $creative = new Creative([...$content, ...$classification, 'context_id' => $context->id, 'source' => CreativeSource::Manual]);
        $creative->account_id = $context->account_id;
        $creative->save();

        return $creative;
    }
}
