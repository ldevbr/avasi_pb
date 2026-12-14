<?php

/*
 * Gerado pelo operador de componentes a partir de uinel/stats/stats_eighteen (sha1 6951e5315158).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_uinel_stats_18',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000],
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'image_2' => ['type' => 'image', 'label' => 'components.fields.image'],
                'image_3' => ['type' => 'image', 'label' => 'components.fields.image'],
            ],
            'default' => [
                [
                    'features' => 'components.samples.list_lines',
                    'title' => 'components.samples.short_text',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_2' => 'components.samples.short_text',
                ],
                [
                    'features' => 'components.samples.list_lines',
                    'title' => 'components.samples.short_text',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_2' => 'components.samples.short_text',
                ],
                [
                    'features' => 'components.samples.list_lines',
                    'title' => 'components.samples.short_text',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_2' => 'components.samples.short_text',
                ],
                [
                    'features' => 'components.samples.list_lines',
                    'title' => 'components.samples.short_text',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_2' => 'components.samples.short_text',
                ],
                [
                    'features' => 'components.samples.list_lines',
                    'title' => 'components.samples.short_text',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_2' => 'components.samples.short_text',
                ],
                [
                    'features' => 'components.samples.list_lines',
                    'title' => 'components.samples.short_text',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_2' => 'components.samples.short_text',
                ],
            ],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
