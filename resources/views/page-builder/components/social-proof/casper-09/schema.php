<?php

/*
 * Gerado pelo operador de componentes a partir de casper/logo-clouds/logo-clouds_nine (sha1 192990819808).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_casper_09',
    'tags' => ['text', 'button', 'logos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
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
                'logo_7' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_8' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_9' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_10' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_11' => ['type' => 'image', 'label' => 'components.fields.logo'],
                'logo_12' => ['type' => 'image', 'label' => 'components.fields.logo'],
            ],
            'default' => [[], []],
        ],
        'logos_2' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'image_2' => ['type' => 'image', 'label' => 'components.fields.image'],
                'image_3' => ['type' => 'image', 'label' => 'components.fields.image'],
                'image_4' => ['type' => 'image', 'label' => 'components.fields.image'],
                'image_5' => ['type' => 'image', 'label' => 'components.fields.image'],
                'image_6' => ['type' => 'image', 'label' => 'components.fields.image'],
            ],
            'default' => [[], []],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
