<?php

/*
 * Gerado pelo operador de componentes a partir de zospace/testimonials/testimonials_nine (sha1 6da061cca5b1).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_zospace_09',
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
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'avatar_2' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_3' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_4' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_5' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_6' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text_2' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_3' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'avatar_7' => ['type' => 'image', 'label' => 'components.fields.avatar'],
            ],
            'default' => [
                [
                    'name' => 'components.samples.person_1',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'quote' => 'components.samples.testimonial_quote',
                    'text_2' => 'components.samples.short_text',
                    'text_3' => 'components.samples.short_text',
                ],
                [
                    'name' => 'components.samples.person_2',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'quote' => 'components.samples.testimonial_quote',
                    'text_2' => 'components.samples.short_text',
                    'text_3' => 'components.samples.short_text',
                ],
                [
                    'name' => 'components.samples.person_3',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'quote' => 'components.samples.testimonial_quote',
                    'text_2' => 'components.samples.short_text',
                    'text_3' => 'components.samples.short_text',
                ],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
