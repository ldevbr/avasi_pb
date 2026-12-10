<?php

namespace App\Actions;

use App\Models\Lead;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Adds a tag to leads.
 */
class TagLeads
{
    /**
     * @param  Collection<int, Lead>  $leads
     */
    public function handle(Collection $leads, string $tag): void
    {
        $tag = trim($tag);

        if ($tag === '' || mb_strlen($tag) > 40) {
            throw ValidationException::withMessages(['tag' => __('forms.validation.rule_tag')]);
        }

        foreach ($leads as $lead) {
            $lead->update(['tags' => array_values(array_unique([...($lead->tags ?? []), $tag]))]);
        }
    }
}
