<?php

/*
 * Gerado pelo operador de componentes a partir de shuffle-ux/logo-clouds/logo-clouds_five (sha1 eda7c84ca73d).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_shuffle_ux_05',
    'tags' => ['text', 'logos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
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
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
