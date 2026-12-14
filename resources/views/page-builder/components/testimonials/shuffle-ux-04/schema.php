<?php

/*
 * Gerado pelo operador de componentes a partir de shuffle-ux/testimonials/testimonials_four (sha1 c49f0b41597b).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_shuffle_ux_04',
    'tags' => ['text', 'photos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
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
            ],
            'default' => [
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.extra_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.extra_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.extra_text'],
            ],
        ],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], [], []],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
