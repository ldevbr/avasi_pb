<?php

/*
 * Gerado pelo operador de componentes a partir de acros/testimonials/testimonials_four (sha1 9b4ef52a6d4b).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_acros_04',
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
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'avatar_2' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_2', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_3', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
