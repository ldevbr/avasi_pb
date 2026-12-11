<?php

/*
 * Gerado pelo operador de componentes a partir de mirga/features/features_eight (sha1 405ca58c9090).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_mirga_08',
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
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
            ],
            'default' => [
                [
                    'title' => 'components.samples.benefit_1',
                    'text' => 'components.samples.benefit_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'title' => 'components.samples.benefit_2',
                    'text' => 'components.samples.benefit_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'title' => 'components.samples.benefit_3',
                    'text' => 'components.samples.benefit_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
