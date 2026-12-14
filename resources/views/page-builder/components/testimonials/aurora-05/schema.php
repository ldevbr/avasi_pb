<?php

/*
 * Gerado pelo operador de componentes a partir de aurora/testimonials/testimonials_five (sha1 c708b6a1ea9a).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_aurora_05',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                [
                    'title' => 'components.samples.list_item',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.short_text',
                    'extra_text_3' => 'components.samples.extra_text',
                ],
                [
                    'title' => 'components.samples.list_item',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.short_text',
                    'extra_text_3' => 'components.samples.extra_text',
                ],
                [
                    'title' => 'components.samples.list_item',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.short_text',
                    'extra_text_3' => 'components.samples.extra_text',
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
