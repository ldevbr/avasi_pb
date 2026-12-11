<?php

/*
 * Gerado pelo operador de componentes a partir de filytreck/features/features_four (sha1 669e682d56f0).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_filytreck_04',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.benefits_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'benefits' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
            ],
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
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
