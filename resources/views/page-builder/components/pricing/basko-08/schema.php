<?php

/*
 * Gerado pelo operador de componentes a partir de basko/pricing/pricing_eight (sha1 afb62a9fa1b4).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_basko_08',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [['text' => 'components.samples.short_text'], ['text' => 'components.samples.short_text'], ['text' => 'components.samples.short_text']],
        ],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.plans',
            'min' => 1,
            'max' => 12,
            'fields' => ['features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000]],
            'default' => [
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
            ],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
