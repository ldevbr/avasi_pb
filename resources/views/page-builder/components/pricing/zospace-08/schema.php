<?php

/*
 * Gerado pelo operador de componentes a partir de zospace/pricing/pricing_eight (sha1 174402c05891).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_zospace_08',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000],
                'name' => ['type' => 'text', 'label' => 'components.fields.plan_name', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'period' => ['type' => 'text', 'label' => 'components.fields.period', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_pro',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'price' => 'components.samples.plan_pro_price',
                    'period' => 'components.samples.plan_period',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
