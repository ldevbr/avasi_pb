<?php

/*
 * Gerado pelo operador de componentes a partir de saturn/pricing/pricing_one (sha1 0eb2bb68a84f).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_saturn_01',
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
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'image_2' => ['type' => 'image', 'label' => 'components.fields.image'],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'image_3' => ['type' => 'image', 'label' => 'components.fields.image'],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'image_4' => ['type' => 'image', 'label' => 'components.fields.image'],
                'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'image_5' => ['type' => 'image', 'label' => 'components.fields.image'],
                'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_5' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                [
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'extra_text_5' => 'components.samples.short_text',
                ],
                [
                    'name' => 'components.samples.plan_pro',
                    'price' => 'components.samples.plan_pro_price',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'extra_text_5' => 'components.samples.short_text',
                ],
                [
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'text' => 'components.samples.list_item',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'extra_text_5' => 'components.samples.short_text',
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
