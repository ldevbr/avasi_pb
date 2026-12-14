<?php

/*
 * Gerado pelo operador de componentes a partir de zospace/pricing/pricing_nine (sha1 95e0f959e1e2).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_zospace_09',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.social_proof'],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000],
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'name' => ['type' => 'text', 'label' => 'components.fields.plan_name', 'max' => 160],
                'price' => ['type' => 'text', 'label' => 'components.fields.price', 'max' => 160],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 1000],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_basic',
                    'price' => 'components.samples.plan_basic_price',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
                [
                    'features' => 'components.samples.plan_features',
                    'name' => 'components.samples.plan_pro',
                    'price' => 'components.samples.plan_pro_price',
                    'text' => 'components.samples.short_text',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.plan_button', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'extra_text_3' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_3']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
