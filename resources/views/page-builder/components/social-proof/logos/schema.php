<?php

return [
    'label' => 'components.items.social_proof_logos',
    'tags' => ['logos'],
    'spacing' => 'md',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'default' => 'components.samples.logos_title'],
        'logos' => [
            'type' => 'repeater',
            'label' => 'components.fields.logos',
            'item_label' => 'name',
            'min' => 1,
            'max' => 10,
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 60, 'required' => true],
                'image' => ['type' => 'image', 'label' => 'components.fields.logo'],
            ],
            'default' => [
                ['name' => 'components.samples.company_1'],
                ['name' => 'components.samples.company_2'],
                ['name' => 'components.samples.company_3'],
                ['name' => 'components.samples.company_4'],
            ],
        ],
    ],
    'elements' => [
        'title' => ['label' => 'components.elements.title', 'default' => true, 'fields' => ['title']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'muted', 'text' => 'muted'],
];
