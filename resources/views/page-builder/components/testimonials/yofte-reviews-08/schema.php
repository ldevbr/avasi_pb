<?php

/*
 * Gerado pelo operador de componentes a partir de yofte/reviews/reviews_eight (sha1 95c184c2640f).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_yofte_reviews_08',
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
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
            ],
            'default' => [
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_1'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_2'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_3'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_1'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_2'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_3'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
