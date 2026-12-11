<?php

/*
 * Gerado pelo operador de componentes a partir de suncealand/logo-clouds/logo-clouds_nine (sha1 e76b0ff99d6c).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_suncealand_09',
    'tags' => ['text', 'logos', 'colored'],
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
                'logo_6' => ['type' => 'image', 'label' => 'components.fields.logo'],
            ],
            'default' => [[], []],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
