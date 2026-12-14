<?php

/*
 * Gerado pelo operador de componentes a partir de nigodo/testimonials/testimonials_eleven (sha1 ea77b019b28b).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_nigodo_11',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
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
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_1', 'role' => 'components.samples.person_role'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_2', 'role' => 'components.samples.person_role'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_3', 'role' => 'components.samples.person_role'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
