<?php

/*
 * Gerado pelo operador de componentes a partir de consulty/pricing/pricing_four (sha1 dddee19afdb8).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_consulty_04',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'components.fields.plan_name', 'max' => 160],
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.short_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'name' => 'components.samples.plan_pro',
                    'price' => 'components.samples.plan_pro_price',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.short_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.short_text',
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
            'default' => [
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
