<?php

/*
 * Social proof: logos of customers or partners and numbers that back the
 * offer.
 */
return [
    'spacing' => 'md',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'default' => 'components.samples.logos_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'logos' => [
            'type' => 'repeater',
            'label' => 'components.fields.logos',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
            ],
            'default' => [[], [], [], [], []],
        ],
        'stats' => [
            'type' => 'repeater',
            'label' => 'components.fields.stats',
            'item_label' => 'value',
            'min' => 1,
            'max' => 6,
            'fields' => [
                'value' => ['type' => 'text', 'label' => 'components.fields.value', 'max' => 20, 'required' => true],
                'label' => ['type' => 'text', 'label' => 'components.fields.label', 'max' => 60, 'required' => true],
            ],
            'default' => [
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
                ['value' => 'components.samples.stat_value_2', 'label' => 'components.samples.stat_label_2'],
                ['value' => 'components.samples.stat_value_3', 'label' => 'components.samples.stat_label_3'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => false, 'fields' => ['badge']],
        'title' => ['label' => 'components.elements.title', 'default' => true, 'fields' => ['title']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => false, 'fields' => ['subtitle']],
        'logos' => ['label' => 'components.elements.logos', 'default' => true, 'fields' => ['logos']],
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary'],
];
