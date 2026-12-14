<?php

/*
 * Gerado pelo operador de componentes a partir de boldui/logo-clouds/logo-clouds_twenty-five (sha1 b5cccf5a8737).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_boldui_25',
    'tags' => ['text', 'logos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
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
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
