<?php

/*
 * Gerado pelo operador de componentes a partir de saturn/call-to-action/call-to-action_fourteen (sha1 6ffd7ca7796d).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.cta_saturn_14',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.cta_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [['text' => 'components.samples.list_item'], ['text' => 'components.samples.list_item'], ['text' => 'components.samples.list_item']],
        ],
        'items_2' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'], ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item']],
        ],
    ],
    'elements' => [
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
        'items_2' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items_2']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
