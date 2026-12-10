<?php

return [
    'label' => 'components.items.benefits_columns',
    'tags' => ['grid', 'icons'],
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.benefits_subtitle'],
        'columns' => ['type' => 'select', 'label' => 'components.fields.columns', 'options' => ['2' => 'components.options.columns_2', '3' => 'components.options.columns_3', '4' => 'components.options.columns_4'], 'default' => '3'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 1,
            'max' => 8,
            'fields' => [
                'icon' => ['type' => 'text', 'label' => 'components.fields.icon', 'max' => 4],
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 60, 'required' => true],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 240],
            ],
            'default' => [
                ['icon' => '⚡', 'title' => 'components.samples.benefit_1', 'text' => 'components.samples.benefit_text'],
                ['icon' => '✓', 'title' => 'components.samples.benefit_2', 'text' => 'components.samples.benefit_text'],
                ['icon' => '★', 'title' => 'components.samples.benefit_3', 'text' => 'components.samples.benefit_text'],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'icons' => ['label' => 'components.elements.icons', 'default' => true],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary'],
];
