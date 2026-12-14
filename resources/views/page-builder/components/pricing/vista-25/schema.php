<?php

/*
 * Gerado pelo operador de componentes a partir de vista/pricing/pricing_twenty-five (sha1 f7803fae0747).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_vista_25',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.short_text'],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000],
                'name' => ['type' => 'text', 'label' => 'components.fields.plan_name', 'max' => 160],
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'period' => ['type' => 'text', 'label' => 'components.fields.period', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
            ],
            'default' => [
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'text' => 'components.samples.short_text',
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_pro',
                    'price' => 'components.samples.plan_pro_price',
                    'period' => 'components.samples.plan_period',
                    'text' => 'components.samples.short_text',
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'text' => 'components.samples.short_text',
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
