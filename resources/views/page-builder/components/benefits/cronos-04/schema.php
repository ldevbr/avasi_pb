<?php

/*
 * Gerado pelo operador de componentes a partir de cronos/features/features_four (sha1 068b9ba2fe8d).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_cronos_04',
    'tags' => ['text', 'image'],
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
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                ['title' => 'components.samples.benefit_1', 'text' => 'components.samples.benefit_text', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['title' => 'components.samples.benefit_2', 'text' => 'components.samples.benefit_text', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['title' => 'components.samples.benefit_3', 'text' => 'components.samples.benefit_text', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['title' => 'components.samples.benefit_1', 'text' => 'components.samples.benefit_text', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
            ],
        ],
        'background' => ['type' => 'image', 'label' => 'components.fields.background_image'],
    ],
    'elements' => [
        'background' => ['label' => 'components.elements.background_image', 'default' => true, 'fields' => ['background']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
