<?php

/*
 * Gerado pelo operador de componentes a partir de consulty/stats/stats_eleven (sha1 7b8770797ce1).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_consulty_stats_11',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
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
            ],
        ],
    ],
    'elements' => [
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
