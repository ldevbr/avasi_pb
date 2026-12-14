<?php

/*
 * Gerado pelo operador de componentes a partir de casper/pricing/pricing_fourteen (sha1 7b436b027e9c).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_casper_14',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'name' => ['type' => 'text', 'label' => 'components.fields.plan_name', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_basic_price',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'name' => 'components.samples.plan_pro',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_pro_price',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_basic_price',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'name' => 'components.samples.plan_pro',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_pro_price',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
