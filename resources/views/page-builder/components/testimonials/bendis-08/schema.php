<?php

/*
 * Gerado pelo operador de componentes a partir de bendis/testimonials/testimonials_eight (sha1 32ec20e311d3).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_bendis_08',
    'tags' => ['text', 'colored'],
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
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                ['name' => 'components.samples.person_1', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_2', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_3', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
