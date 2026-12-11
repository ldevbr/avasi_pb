<?php

/*
 * Gerado pelo operador de componentes a partir de metis/features/features_twenty-four (sha1 f88ee033e9df).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_metis_24',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.benefits_subtitle'],
        'benefits' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 1,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image'], 'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160]],
            'default' => [
                ['title' => 'components.samples.benefit_1'],
                ['title' => 'components.samples.benefit_2'],
                ['title' => 'components.samples.benefit_3'],
                ['title' => 'components.samples.benefit_1'],
                ['title' => 'components.samples.benefit_2'],
                ['title' => 'components.samples.benefit_3'],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
