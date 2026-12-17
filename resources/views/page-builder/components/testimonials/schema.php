<?php

/*
 * Testimonials: what customers say, with name, role and photo.
 */
return [
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.testimonials',
            'item_label' => 'name',
            'min' => 1,
            'max' => 9,
            'fields' => [
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 400, 'required' => true],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 60, 'required' => true],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 60],
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
            ],
            'default' => [
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_1', 'role' => 'components.samples.person_role'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_2', 'role' => 'components.samples.person_role'],
                ['quote' => 'components.samples.testimonial_quote', 'name' => 'components.samples.person_3', 'role' => 'components.samples.person_role'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => false, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => false, 'fields' => ['subtitle']],
        'button' => ['label' => 'components.elements.button', 'default' => false, 'fields' => ['button']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'roles' => ['label' => 'components.elements.roles', 'default' => true],
        'avatars' => ['label' => 'components.elements.avatars', 'default' => true],
    ],
    'colors' => ['background' => 'surface', 'heading' => 'text', 'text' => 'muted', 'surface' => 'bg', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
