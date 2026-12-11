<?php

/*
 * Gerado pelo operador de componentes a partir de vista/headers/headers_eighteen (sha1 2958036703d4).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.hero_vista_18',
    'tags' => ['text', 'image'],
    'spacing' => 'lg',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.hero_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.hero_subtitle'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [['text' => 'components.samples.list_item'], ['text' => 'components.samples.list_item']],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
