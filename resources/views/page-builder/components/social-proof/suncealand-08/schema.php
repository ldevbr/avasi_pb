<?php

/*
 * Gerado pelo operador de componentes a partir de suncealand/logo-clouds/logo-clouds_eight (sha1 bb3c7ef3e3f4).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_suncealand_08',
    'tags' => ['text', 'logos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
        'logos' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_2' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_3' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_4' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_5' => ['type' => 'image', 'label' => 'components.fields.logo'],
            ],
            'default' => [[], [], []],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
