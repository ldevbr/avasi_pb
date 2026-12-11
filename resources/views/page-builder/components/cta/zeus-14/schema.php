<?php

/*
 * Gerado pelo operador de componentes a partir de zeus/call-to-action/call-to-action_fourteen (sha1 1caeca3eccac).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.cta_zeus_14',
    'tags' => ['text', 'button', 'image', 'photos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.cta_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.cta_text'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'image_2' => ['type' => 'image', 'label' => 'components.fields.images'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], [], []],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'image_2' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['image_2']],
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
