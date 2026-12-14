<?php

/*
 * Gerado pelo operador de componentes a partir de dashy/stats/stats_eleven (sha1 e695c85b426f).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_dashy_stats_11',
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
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text', 'extra_text_2' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text', 'extra_text_2' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text', 'extra_text_2' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text', 'extra_text_2' => 'components.samples.short_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text', 'extra_text_2' => 'components.samples.short_text'],
            ],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
