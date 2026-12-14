<?php

/*
 * Gerado pelo operador de componentes a partir de vista/testimonials/testimonials_eight (sha1 4f4ddbdd3e56).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_vista_08',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'avatar_2' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_2' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_3' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                [
                    'name' => 'components.samples.person_1',
                    'role' => 'components.samples.person_role',
                    'quote' => 'components.samples.testimonial_quote',
                    'text' => 'components.samples.short_text',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                ],
                [
                    'name' => 'components.samples.person_2',
                    'role' => 'components.samples.person_role',
                    'quote' => 'components.samples.testimonial_quote',
                    'text' => 'components.samples.short_text',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                ],
            ],
        ],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text'],
            ],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
