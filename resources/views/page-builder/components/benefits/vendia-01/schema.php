<?php

/*
 * Gerado pelo operador de componentes a partir de vendia/features/features_one (sha1 4960e00e5fb6).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_vendia_01',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.benefits_subtitle'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.social_proof'],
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
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
