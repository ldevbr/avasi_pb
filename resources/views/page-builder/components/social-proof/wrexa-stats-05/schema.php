<?php

/*
 * Gerado pelo operador de componentes a partir de wrexa/stats/stats_five (sha1 8c92154fa80e).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_wrexa_stats_05',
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
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'value' => 'components.samples.stat_value',
                    'label' => 'components.samples.stat_label',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'value' => 'components.samples.stat_value',
                    'label' => 'components.samples.stat_label',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'value' => 'components.samples.stat_value',
                    'label' => 'components.samples.stat_label',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'value' => 'components.samples.stat_value',
                    'label' => 'components.samples.stat_label',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
