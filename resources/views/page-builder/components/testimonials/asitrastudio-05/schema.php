<?php

/*
 * Gerado pelo operador de componentes a partir de asitrastudio/testimonials/testimonials_five (sha1 4d26ca44fc86).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_asitrastudio_05',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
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
            ],
            'default' => [
                ['name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_2', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_3', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'quote' => 'components.samples.testimonial_quote'],
            ],
        ],
    ],
    'elements' => [
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
