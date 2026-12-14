<?php

/*
 * Gerado pelo operador de componentes a partir de bendis/faq/faq_eleven (sha1 844c73546998).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_bendis_11',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
                ['text' => 'components.samples.short_text'],
            ],
        ],
        'items_2' => [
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
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
        'items_2' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items_2']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
