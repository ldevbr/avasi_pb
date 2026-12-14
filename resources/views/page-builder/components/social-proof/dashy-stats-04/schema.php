<?php

/*
 * Gerado pelo operador de componentes a partir de dashy/stats/stats_four (sha1 8a06b8aa5ca0).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_dashy_stats_04',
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
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                ['title' => 'components.samples.short_text', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.short_text'],
            ],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
