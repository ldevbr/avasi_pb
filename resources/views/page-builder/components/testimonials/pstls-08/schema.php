<?php

/*
 * Gerado pelo operador de componentes a partir de pstls/testimonials/testimonials_eight (sha1 dbf47e14125f).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_pstls_08',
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
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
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
                [
                    'name' => 'components.samples.person_3',
                    'role' => 'components.samples.person_role',
                    'quote' => 'components.samples.testimonial_quote',
                    'text' => 'components.samples.short_text',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
