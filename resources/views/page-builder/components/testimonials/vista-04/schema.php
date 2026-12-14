<?php

/*
 * Gerado pelo operador de componentes a partir de vista/testimonials/testimonials_four (sha1 abd5cd64c839).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_vista_04',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 1,
            'max' => 12,
            'fields' => ['quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000]],
            'default' => [['quote' => 'components.samples.testimonial_quote'], ['quote' => 'components.samples.testimonial_quote'], ['quote' => 'components.samples.testimonial_quote']],
        ],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
            ],
        ],
    ],
    'elements' => [
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
