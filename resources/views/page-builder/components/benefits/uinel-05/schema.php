<?php

/*
 * Gerado pelo operador de componentes a partir de uinel/features/features_five (sha1 7d14fa8f9f1d).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_uinel_05',
    'tags' => ['text'],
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
                ['title' => 'components.samples.benefit_1', 'text' => 'components.samples.benefit_text', 'extra_text' => 'components.samples.extra_text'],
                ['title' => 'components.samples.benefit_2', 'text' => 'components.samples.benefit_text', 'extra_text' => 'components.samples.extra_text'],
                ['title' => 'components.samples.benefit_3', 'text' => 'components.samples.benefit_text', 'extra_text' => 'components.samples.extra_text'],
                ['title' => 'components.samples.benefit_1', 'text' => 'components.samples.benefit_text', 'extra_text' => 'components.samples.extra_text'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
