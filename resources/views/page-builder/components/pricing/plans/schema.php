<?php

return [
    'label' => 'components.items.pricing_plans',
    'tags' => ['cards', 'button'],
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.plans',
            'item_label' => 'name',
            'min' => 1,
            'max' => 4,
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'components.fields.plan_name', 'max' => 60, 'required' => true],
                'badge' => ['type' => 'text', 'label' => 'components.fields.plan_badge', 'max' => 30],
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 30, 'required' => true],
                'period' => ['type' => 'text', 'label' => 'components.fields.period', 'max' => 20],
                'features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                ['name' => 'components.samples.plan_basic', 'price' => 'components.samples.plan_basic_price', 'period' => 'components.samples.plan_period', 'features' => 'components.samples.plan_features', 'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']]],
                ['name' => 'components.samples.plan_pro', 'badge' => 'components.samples.plan_badge', 'price' => 'components.samples.plan_pro_price', 'period' => 'components.samples.plan_period', 'features' => 'components.samples.plan_features', 'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']]],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
