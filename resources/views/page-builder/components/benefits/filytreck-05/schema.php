<?php

/*
 * Gerado pelo operador de componentes a partir de filytreck/features/features_five (sha1 b854f08c6305).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_filytreck_05',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.benefits_subtitle'],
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
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
                'image_2' => ['type' => 'image', 'label' => 'components.fields.image'],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button_2' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'title' => 'components.samples.benefit_1',
                    'text' => 'components.samples.benefit_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'title' => 'components.samples.benefit_2',
                    'text' => 'components.samples.benefit_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'title' => 'components.samples.benefit_3',
                    'text' => 'components.samples.benefit_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
            ],
        ],
        'background' => ['type' => 'image', 'label' => 'components.fields.background_image'],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'background' => ['label' => 'components.elements.background_image', 'default' => true, 'fields' => ['background']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
