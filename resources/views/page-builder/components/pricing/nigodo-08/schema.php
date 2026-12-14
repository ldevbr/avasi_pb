<?php

/*
 * Gerado pelo operador de componentes a partir de nigodo/pricing/pricing_eight (sha1 ce1b699f0786).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_nigodo_08',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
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
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.short_text',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'name' => 'components.samples.plan_pro',
                    'text' => 'components.samples.short_text',
                    'price' => 'components.samples.plan_pro_price',
                    'period' => 'components.samples.plan_period',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.short_text',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
