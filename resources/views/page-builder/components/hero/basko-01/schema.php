<?php

/*
 * Gerado pelo operador de componentes a partir de basko/headers/headers_one (sha1 01456c4521c5).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.hero_basko_01',
    'tags' => ['text', 'button', 'image', 'photos'],
    'spacing' => 'lg',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.hero_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.note'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'avatars' => [
            'type' => 'repeater',
            'label' => 'components.fields.avatars',
            'min' => 0,
            'max' => 12,
            'fields' => ['avatar' => ['type' => 'image', 'label' => 'components.fields.avatar']],
            'default' => [[], [], []],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'avatars' => ['label' => 'components.elements.avatars', 'default' => true, 'fields' => ['avatars']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
