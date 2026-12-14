<?php

/*
 * Gerado pelo operador de componentes a partir de zospace/stats/stats_four (sha1 d7d818abd989).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_zospace_stats_04',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'stats' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'value',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'value' => ['type' => 'text', 'label' => 'components.fields.value', 'max' => 160],
                'label' => ['type' => 'text', 'label' => 'components.fields.label', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label', 'extra_text' => 'components.samples.extra_text'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label', 'extra_text' => 'components.samples.extra_text'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label', 'extra_text' => 'components.samples.extra_text'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label', 'extra_text' => 'components.samples.extra_text'],
            ],
        ],
    ],
    'elements' => [
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
