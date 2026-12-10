<?php

namespace App\Actions;

use App\Models\Form;
use App\PageBuilder\FormSchema;
use Illuminate\Validation\ValidationException;

/**
 * Saves name, fields, rules and settings of a form after validation.
 */
class SaveForm
{
    /**
     * @param  array<string, mixed>  $state  name, fields, rules, settings
     */
    public function handle(Form $form, array $state): Form
    {
        $name = trim((string) ($state['name'] ?? $form->name));

        if ($name === '' || mb_strlen($name) > 80) {
            throw ValidationException::withMessages(['name' => __('forms.validation.name')]);
        }

        $normalized = FormSchema::normalize($state, $form->site);

        $form->update(['name' => $name, ...$normalized]);

        return $form;
    }
}
