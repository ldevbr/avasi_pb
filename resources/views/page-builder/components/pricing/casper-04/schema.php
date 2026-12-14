<?php

/*
 * Gerado pelo operador de componentes a partir de casper/pricing/pricing_four (sha1 7ff9298ee402).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_casper_04',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'price',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000],
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'name' => ['type' => 'text', 'label' => 'components.fields.plan_name', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'features' => 'components.samples.plan_features',
                    'price' => 'components.samples.plan_basic_price',
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'price' => 'components.samples.plan_pro_price',
                    'name' => 'components.samples.plan_pro',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'price' => 'components.samples.plan_basic_price',
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
