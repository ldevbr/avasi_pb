<?php

/*
 * Gerado pelo operador de componentes a partir de flow/testimonials/testimonials_one (sha1 8250de512658).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_flow_01',
    'tags' => ['text', 'photos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], [], []],
        ],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
            ],
            'default' => [
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_1', 'role' => 'components.samples.person_role'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_2', 'role' => 'components.samples.person_role'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_3', 'role' => 'components.samples.person_role'],
            ],
        ],
    ],
    'elements' => [
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
