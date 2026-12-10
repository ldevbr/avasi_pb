<?php

namespace App\PageBuilder;

use App\Models\Form;

/**
 * The part of a form's rules the browser may run to anticipate them: only
 * "hide field" and "make required". Blocking and integration rules never
 * leave the server, so visitors cannot read the criteria.
 */
final class FormClientRules
{
    /**
     * @return list<array{match: string, conditions: list<array<string, string>>, actions: list<array<string, string>>}>
     */
    public static function for(Form $form): array
    {
        $rules = [];

        foreach ($form->rules ?? [] as $rule) {
            $actions = array_values(array_filter(
                $rule['actions'] ?? [],
                fn (array $action): bool => in_array($action['type'] ?? null, ['hide_field', 'require_field'], true),
            ));

            if (($rule['enabled'] ?? true) && $actions !== []) {
                $rules[] = ['match' => $rule['match'] ?? 'all', 'conditions' => $rule['conditions'] ?? [], 'actions' => $actions];
            }
        }

        return $rules;
    }
}
