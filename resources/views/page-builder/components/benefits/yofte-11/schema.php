<?php

/*
 * Gerado pelo operador de componentes a partir de yofte/features/features_eleven (sha1 03fa83b938b3).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_yofte_11',
    'tags' => ['text', 'colored'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'benefits' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                ['title' => 'components.samples.benefit_1', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.extra_text'],
                ['title' => 'components.samples.benefit_2', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.extra_text'],
                ['title' => 'components.samples.benefit_3', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.extra_text'],
                ['title' => 'components.samples.benefit_1', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.extra_text'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
