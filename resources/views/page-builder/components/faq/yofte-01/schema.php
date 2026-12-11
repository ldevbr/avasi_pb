<?php

/*
 * Gerado pelo operador de componentes a partir de yofte/faq/faq_one (sha1 a16ef7d57eac).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_yofte_01',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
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
                ['button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.list_item'],
                ['button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'text' => 'components.samples.list_item'],
            ],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
