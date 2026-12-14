<?php

/*
 * Gerado pelo operador de componentes a partir de shuffle-ux/call-to-action/call-to-action_eleven (sha1 3cc840ccaffa).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.cta_shuffle_ux_11',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.cta_title'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
            ],
        ],
    ],
    'elements' => [
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
