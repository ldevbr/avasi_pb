<?php

/*
 * Gerado pelo operador de componentes a partir de filytreck/testimonials/testimonials_nine (sha1 c21e4c6fd945).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_filytreck_09',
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
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'avatar_2' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_3' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_4' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_5' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'avatar_6' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
            ],
            'default' => [
                ['name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_2', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_3', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_2', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text', 'quote' => 'components.samples.testimonial_quote'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
