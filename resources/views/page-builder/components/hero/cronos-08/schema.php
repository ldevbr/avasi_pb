<?php

/*
 * Gerado pelo operador de componentes a partir de cronos/headers/headers_eight (sha1 fa13fbc1c8df).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.hero_cronos_08',
    'tags' => ['text', 'button', 'logos', 'photos'],
    'spacing' => 'lg',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.hero_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.hero_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], [], []],
        ],
        'logos' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['logo' => ['type' => 'image', 'label' => 'components.fields.logo']],
            'default' => [[], [], [], [], []],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
        'logos' => ['label' => 'components.elements.logos', 'default' => true, 'fields' => ['logos']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
