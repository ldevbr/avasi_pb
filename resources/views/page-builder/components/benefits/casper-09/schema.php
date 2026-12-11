<?php

/*
 * Gerado pelo operador de componentes a partir de casper/features/features_nine (sha1 7661c5a7ce2f).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_casper_09',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.benefits_subtitle'],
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
            ],
        ],
        'background' => ['type' => 'image', 'label' => 'components.fields.background_image'],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'background' => ['label' => 'components.elements.background_image', 'default' => true, 'fields' => ['background']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
