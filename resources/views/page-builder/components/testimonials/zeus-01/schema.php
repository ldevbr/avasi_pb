<?php

/*
 * Gerado pelo operador de componentes a partir de zeus/testimonials/testimonials_one (sha1 c40138f5af73).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_zeus_01',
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
    ],
    'elements' => [
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
