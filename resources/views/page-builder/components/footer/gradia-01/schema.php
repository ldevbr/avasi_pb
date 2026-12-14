<?php

/*
 * Gerado pelo operador de componentes a partir de gradia/footer/footer_one (sha1 212b9157f191).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.footer_gradia_01',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'required' => true, 'default' => 'components.samples.brand'],
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'menu_2' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'menu_3' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [['text' => 'components.samples.short_text'], ['text' => 'components.samples.short_text'], ['text' => 'components.samples.short_text']],
        ],
        'items_2' => [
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
        'logo' => ['label' => 'components.elements.logo', 'default' => true, 'fields' => ['logo']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
        'menu_2' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu_2']],
        'menu_3' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu_3']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
        'items_2' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items_2']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
