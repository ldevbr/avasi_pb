<?php

/*
 * Gerado pelo operador de componentes a partir de flaro/testimonials/testimonials_eight (sha1 4ae0a6b00b93).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_flaro_08',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
            ],
            'default' => [
                ['name' => 'components.samples.person_1', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role'],
                ['name' => 'components.samples.person_2', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role'],
                ['name' => 'components.samples.person_3', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role'],
                ['name' => 'components.samples.person_1', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
