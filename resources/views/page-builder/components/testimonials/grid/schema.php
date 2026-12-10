<?php

return [
    'label' => 'components.items.testimonials_grid',
    'tags' => ['grid', 'photos'],
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'items' => [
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
        'roles' => ['label' => 'components.elements.roles', 'default' => true],
        'avatars' => ['label' => 'components.elements.avatars', 'default' => true],
    ],
    'colors' => ['background' => 'surface', 'heading' => 'text', 'text' => 'muted', 'surface' => 'bg', 'accent' => 'primary'],
];
