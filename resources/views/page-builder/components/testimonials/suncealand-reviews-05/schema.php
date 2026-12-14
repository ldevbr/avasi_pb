<?php

/*
 * Gerado pelo operador de componentes a partir de suncealand/reviews/reviews_five (sha1 2a465a75a46b).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_suncealand_reviews_05',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => ['title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160], 'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
            ],
        ],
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
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
