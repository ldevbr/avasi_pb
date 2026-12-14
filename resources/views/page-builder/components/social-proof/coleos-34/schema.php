<?php

/*
 * Gerado pelo operador de componentes a partir de coleos/logo-clouds/logo-clouds_thirty-four (sha1 b410110b45cf).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_coleos_34',
    'tags' => ['text', 'logos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [['text' => 'components.samples.short_text'], ['text' => 'components.samples.short_text']],
        ],
        'logos' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 1,
            'max' => 12,
            'fields' => ['logo' => ['type' => 'image', 'label' => 'components.fields.logo']],
            'default' => [[], [], [], [], [], []],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
