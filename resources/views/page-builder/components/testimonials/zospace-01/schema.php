<?php

/*
 * Gerado pelo operador de componentes a partir de zospace/testimonials/testimonials_one (sha1 623d17b8c4e5).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_zospace_01',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'avatar_2' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_3' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_4' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_5' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_6' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'avatar_7' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'avatar_8' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_9' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_10' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_11' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_12' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text_2' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_3' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                [
                    'quote' => 'components.samples.testimonial_quote',
                    'name' => 'components.samples.person_1',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.short_text',
                    'text_3' => 'components.samples.short_text',
                ],
                [
                    'quote' => 'components.samples.testimonial_quote',
                    'name' => 'components.samples.person_2',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.short_text',
                    'text_3' => 'components.samples.short_text',
                ],
                [
                    'quote' => 'components.samples.testimonial_quote',
                    'name' => 'components.samples.person_3',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.short_text',
                    'text_3' => 'components.samples.short_text',
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
