<?php

/*
 * Gerado pelo operador de componentes a partir de suncealand/features/features_nine (sha1 1791a0872d8a).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_suncealand_09',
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
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_5' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_6' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                [
                    'title' => 'components.samples.benefit_1',
                    'text' => 'components.samples.benefit_text',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'extra_text_5' => 'components.samples.extra_text',
                    'extra_text_6' => 'components.samples.extra_text',
                ],
                [
                    'title' => 'components.samples.benefit_2',
                    'text' => 'components.samples.benefit_text',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'extra_text_5' => 'components.samples.extra_text',
                    'extra_text_6' => 'components.samples.extra_text',
                ],
                [
                    'title' => 'components.samples.benefit_3',
                    'text' => 'components.samples.benefit_text',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'extra_text_5' => 'components.samples.extra_text',
                    'extra_text_6' => 'components.samples.extra_text',
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
