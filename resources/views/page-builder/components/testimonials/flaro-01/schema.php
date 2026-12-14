<?php

/*
 * Gerado pelo operador de componentes a partir de flaro/testimonials/testimonials_one (sha1 cdfee96ebb53).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_flaro_01',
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
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                ['name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_2', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_3', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_2', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_3', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote', 'text' => 'components.samples.short_text'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
