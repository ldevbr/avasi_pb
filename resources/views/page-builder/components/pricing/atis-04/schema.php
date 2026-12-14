<?php

/*
 * Gerado pelo operador de componentes a partir de atis/pricing/pricing_four (sha1 9d53e47d3a71).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_atis_04',
    'tags' => ['text', 'button', 'colored'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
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
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'period' => ['type' => 'text', 'label' => 'components.fields.period', 'max' => 160],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_basic_price',
                    'extra_text' => 'components.samples.short_text',
                    'period' => 'components.samples.plan_period',
                    'extra_text_2' => 'components.samples.short_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'name' => 'components.samples.plan_pro',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_pro_price',
                    'extra_text' => 'components.samples.short_text',
                    'period' => 'components.samples.plan_period',
                    'extra_text_2' => 'components.samples.short_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
