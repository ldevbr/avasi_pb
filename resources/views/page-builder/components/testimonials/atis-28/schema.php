<?php

/*
 * Gerado pelo operador de componentes a partir de atis/testimonials/testimonials_twenty-eight (sha1 dc23c69d1da1).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_atis_28',
    'tags' => ['text', 'colored'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'avatar_2' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text_2' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_3' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_4' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'avatar_3' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text_5' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_6' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                [
                    'quote' => 'components.samples.testimonial_quote',
                    'name' => 'components.samples.person_1',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                    'text_4' => 'components.samples.list_item',
                    'text_5' => 'components.samples.short_text',
                    'text_6' => 'components.samples.list_item',
                ],
                [
                    'quote' => 'components.samples.testimonial_quote',
                    'name' => 'components.samples.person_2',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                    'text_4' => 'components.samples.list_item',
                    'text_5' => 'components.samples.short_text',
                    'text_6' => 'components.samples.list_item',
                ],
                [
                    'quote' => 'components.samples.testimonial_quote',
                    'name' => 'components.samples.person_3',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                    'text_4' => 'components.samples.list_item',
                    'text_5' => 'components.samples.short_text',
                    'text_6' => 'components.samples.list_item',
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
