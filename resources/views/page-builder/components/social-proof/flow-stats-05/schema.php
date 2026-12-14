<?php

/*
 * Gerado pelo operador de componentes a partir de flow/stats/stats_five (sha1 65e5cbbcf5ff).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_flow_stats_05',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => ['title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160], 'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.list_item'],
            ],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
