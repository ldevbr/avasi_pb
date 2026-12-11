<?php

/*
 * Gerado pelo operador de componentes a partir de flex/pricing/pricing_four (sha1 f689a55c1fa2).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_flex_04',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_5' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_6' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.social_proof'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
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
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'period' => ['type' => 'text', 'label' => 'components.fields.period', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
                'button_2' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_basic',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_basic_price',
                    'period' => 'components.samples.plan_period',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_pro',
                    'text' => 'components.samples.list_item',
                    'price' => 'components.samples.plan_pro_price',
                    'period' => 'components.samples.plan_period',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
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
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'extra_text_3' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_3']],
        'extra_text_4' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_4']],
        'extra_text_5' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_5']],
        'extra_text_6' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_6']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
