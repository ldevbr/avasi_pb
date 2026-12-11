<?php

/*
 * Gerado pelo operador de componentes a partir de metis/faq/faq_four (sha1 acac50437300).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_metis_04',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['button' => ['type' => 'button', 'label' => 'components.fields.button'], 'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [
                ['button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.list_item'],
                ['button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.list_item'],
                ['button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.list_item'],
                ['button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.list_item'],
            ],
        ],
    ],
    'elements' => [
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
