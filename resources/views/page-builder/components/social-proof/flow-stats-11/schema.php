<?php

/*
 * Gerado pelo operador de componentes a partir de flow/stats/stats_eleven (sha1 c64a43cc7284).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_flow_stats_11',
    'tags' => ['text', 'colored'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_2' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'stats' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'value',
            'min' => 0,
            'max' => 12,
            'fields' => ['value' => ['type' => 'text', 'label' => 'components.fields.value', 'max' => 160], 'label' => ['type' => 'text', 'label' => 'components.fields.label', 'max' => 160]],
            'default' => [['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'], ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label']],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
