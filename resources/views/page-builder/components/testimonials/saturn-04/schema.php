<?php

/*
 * Gerado pelo operador de componentes a partir de saturn/testimonials/testimonials_four (sha1 8fd53c20882a).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_saturn_04',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'avatar_2' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'avatar_3' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text_2' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_3' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'avatar_4' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text_4' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_5' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                [
                    'name' => 'components.samples.person_1',
                    'quote' => 'components.samples.testimonial_quote',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                    'text_4' => 'components.samples.short_text',
                    'text_5' => 'components.samples.list_item',
                ],
                [
                    'name' => 'components.samples.person_2',
                    'quote' => 'components.samples.testimonial_quote',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                    'text_4' => 'components.samples.short_text',
                    'text_5' => 'components.samples.list_item',
                ],
                [
                    'name' => 'components.samples.person_3',
                    'quote' => 'components.samples.testimonial_quote',
                    'role' => 'components.samples.person_role',
                    'text' => 'components.samples.list_item',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                    'text_4' => 'components.samples.short_text',
                    'text_5' => 'components.samples.list_item',
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
