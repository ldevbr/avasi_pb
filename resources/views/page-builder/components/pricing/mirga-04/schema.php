<?php

/*
 * Gerado pelo operador de componentes a partir de mirga/pricing/pricing_four (sha1 d88f9173cf34).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_mirga_04',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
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
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_pro',
                    'price' => 'components.samples.plan_pro_price',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
            ],
        ],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [['text' => 'components.samples.list_item'], ['text' => 'components.samples.list_item'], ['text' => 'components.samples.list_item'], ['text' => 'components.samples.list_item']],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'extra_text_3' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_3']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
