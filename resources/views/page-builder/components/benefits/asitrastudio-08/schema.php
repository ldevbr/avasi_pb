<?php

/*
 * Gerado pelo operador de componentes a partir de asitrastudio/features/features_eight (sha1 4f1e7d27c5d4).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_asitrastudio_08',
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
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
