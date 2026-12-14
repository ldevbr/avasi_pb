<?php

/*
 * Gerado pelo operador de componentes a partir de dashy/stats/stats_nine (sha1 a1f59bae189d).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_dashy_stats_09',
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
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text'],
            ],
        ],
        'items_2' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [['text' => 'components.samples.short_text'], ['text' => 'components.samples.short_text']],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
        'items_2' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items_2']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
