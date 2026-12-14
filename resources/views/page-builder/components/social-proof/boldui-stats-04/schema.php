<?php

/*
 * Gerado pelo operador de componentes a partir de boldui/stats/stats_four (sha1 76630de223b1).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_boldui_stats_04',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'stats' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'value',
            'min' => 0,
            'max' => 12,
            'fields' => ['value' => ['type' => 'text', 'label' => 'components.fields.value', 'max' => 160], 'label' => ['type' => 'text', 'label' => 'components.fields.label', 'max' => 160]],
            'default' => [
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
