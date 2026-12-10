<?php

namespace App\Actions;

use App\Models\Form;
use App\Models\Site;
use App\PageBuilder\FormSchema;
use Illuminate\Validation\ValidationException;

/**
 * Creates a form on a site with name and e-mail fields and default settings.
 */
class CreateForm
{
    public function handle(Site $site, string $name): Form
    {
        $name = trim($name);

        if ($name === '' || mb_strlen($name) > 80) {
            throw ValidationException::withMessages(['name' => __('forms.validation.name')]);
        }

        $form = new Form([
            'site_id' => $site->id,
            'name' => $name,
            'fields' => FormSchema::starterFields(),
            'rules' => [],
            'settings' => FormSchema::defaultSettings(),
        ]);
        $form->account_id = $site->account_id;
        $form->save();

        return $form;
    }
}
