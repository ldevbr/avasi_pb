<?php

namespace App\Actions;

use App\Models\Form;

/**
 * Copies a form (fields, rules and settings). Leads are not copied.
 */
class DuplicateForm
{
    public function handle(Form $form): Form
    {
        $copy = $form->replicate();
        $copy->name = mb_substr($form->name.' '.__('pages.copy_suffix'), 0, 80);
        $copy->account_id = $form->account_id;
        $copy->save();

        return $copy;
    }
}
