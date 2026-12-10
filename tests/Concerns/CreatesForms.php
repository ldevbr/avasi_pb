<?php

namespace Tests\Concerns;

use App\Actions\CreateForm;
use App\Models\Form;
use App\Models\Site;
use App\PageBuilder\FormSchema;
use App\Support\CurrentAccount;

/**
 * Forms with given fields, rules and settings; the site's account becomes
 * the current one.
 */
trait CreatesForms
{
    /**
     * @param  list<array<string, mixed>>|null  $fields
     * @param  list<array<string, mixed>>  $rules
     * @param  array<string, mixed>  $settings
     */
    protected function formWith(?Site $site = null, ?array $fields = null, array $rules = [], array $settings = []): Form
    {
        $site ??= Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);

        $form = app(CreateForm::class)->handle($site, 'Matrícula');
        $form->update([
            'fields' => $fields ?? FormSchema::starterFields(),
            'rules' => $rules,
            'settings' => array_replace(FormSchema::defaultSettings(), $settings),
        ]);

        return $form;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function field(string $key, string $type = 'text', array $overrides = []): array
    {
        return ['id' => $key, 'key' => $key, 'type' => $type, 'label' => ucfirst($key), 'placeholder' => null, 'required' => false, 'options' => [], 'value' => null, ...$overrides];
    }

    /**
     * @param  list<array{0: string, 1: string, 2?: string}>  $conditions  [source, operator, value]
     * @param  list<array{0: string, 1?: string}>  $actions  [type, value]
     * @return array<string, mixed>
     */
    protected function rule(array $conditions, array $actions, string $match = 'all'): array
    {
        return [
            'id' => uniqid(),
            'enabled' => true,
            'match' => $match,
            'conditions' => array_map(fn (array $c): array => ['source' => $c[0], 'operator' => $c[1], 'value' => $c[2] ?? ''], $conditions),
            'actions' => array_map(fn (array $a): array => ['type' => $a[0], 'value' => $a[1] ?? null], $actions),
        ];
    }
}
