<?php

/*
 * Gerado pelo operador de componentes a partir de boldui/features/features_four (sha1 1879d45ce8fb).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_boldui_04',
    'tags' => ['text', 'image', 'photos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], []],
        ],
    ],
    'elements' => [
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
