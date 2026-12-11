<?php

/*
 * Gerado pelo operador de componentes a partir de acros/features/features_five (sha1 f2c61109cbb6).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_acros_05',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'benefits' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 1,
            'max' => 12,
            'fields' => ['title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160], 'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000]],
            'default' => [
                ['title' => 'components.samples.benefit_1', 'text' => 'components.samples.benefit_text'],
                ['title' => 'components.samples.benefit_2', 'text' => 'components.samples.benefit_text'],
                ['title' => 'components.samples.benefit_3', 'text' => 'components.samples.benefit_text'],
                ['title' => 'components.samples.benefit_1', 'text' => 'components.samples.benefit_text'],
                ['title' => 'components.samples.benefit_2', 'text' => 'components.samples.benefit_text'],
                ['title' => 'components.samples.benefit_3', 'text' => 'components.samples.benefit_text'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
