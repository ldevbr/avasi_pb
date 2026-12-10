<?php

namespace App\Actions;

use App\Enums\ContextEntryKind;
use App\Models\Context;
use App\Models\ContextEntry;
use Illuminate\Support\Facades\Validator;

/**
 * Creates or updates a row of a context table. Only the kind's fields are
 * kept; an entry is edited only in the context that owns it.
 */
class SaveContextEntry
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Context $context, ContextEntryKind $kind, array $data, ?ContextEntry $entry = null): ContextEntry
    {
        abort_if($entry !== null && ($entry->context_id !== $context->id || $entry->kind !== $kind), 404);

        $rules = [];
        $clean = [];

        foreach ($kind->fields() as $field => $definition) {
            $value = $data[$field] ?? null;
            $clean[$field] = is_string($value) ? trim($value) : null;
            $rules[$field] = [$definition['required'] ? 'required' : 'nullable', 'string', 'max:'.$definition['max']];
        }

        $attributes = collect($kind->fields())->mapWithKeys(fn (array $definition, string $field): array => [$field => $kind->fieldLabel($field)])->all();
        $valid = Validator::make($clean, $rules, [], $attributes)->validate();
        $valid = array_filter($valid, fn (mixed $value): bool => filled($value));

        if ($entry === null) {
            $entry = new ContextEntry([
                'context_id' => $context->id,
                'kind' => $kind,
                'position' => (int) $context->entries()->where('kind', $kind)->max('position') + 1,
            ]);
            $entry->account_id = $context->account_id;
        }

        $entry->data = $valid;
        $entry->save();

        return $entry;
    }
}
