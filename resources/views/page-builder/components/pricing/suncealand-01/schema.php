<?php

/*
 * Gerado pelo operador de componentes a partir de suncealand/pricing/pricing_one (sha1 e42a7760edbb).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_suncealand_01',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'components.fields.plan_name', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'period' => ['type' => 'text', 'label' => 'components.fields.period', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                [
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'extra_text' => 'components.samples.short_text',
                ],
                [
                    'name' => 'components.samples.plan_pro',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_pro_price',
                    'period' => 'components.samples.plan_period',
                    'extra_text' => 'components.samples.short_text',
                ],
                [
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'extra_text' => 'components.samples.short_text',
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
