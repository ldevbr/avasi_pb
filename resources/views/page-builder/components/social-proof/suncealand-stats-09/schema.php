<?php

/*
 * Gerado pelo operador de componentes a partir de suncealand/stats/stats_nine (sha1 73ae42ad7e34).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_suncealand_stats_09',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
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
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
