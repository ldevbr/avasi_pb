<?php

/*
 * Gerado pelo operador de componentes a partir de filytreck/headers/headers_five (sha1 0d44d2b5fb3e).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.hero_filytreck_05',
    'tags' => ['text', 'button', 'image', 'photos'],
    'spacing' => 'lg',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.hero_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.hero_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'image_2' => ['type' => 'image', 'label' => 'components.fields.images'],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], []],
        ],
        'background' => ['type' => 'image', 'label' => 'components.fields.background_image'],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'image_2' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['image_2']],
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
        'background' => ['label' => 'components.elements.background_image', 'default' => true, 'fields' => ['background']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
