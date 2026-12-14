<?php

/*
 * Gerado pelo operador de componentes a partir de shuffle-ux/faq/faq_four (sha1 582ac3bd306c).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_shuffle_ux_04',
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
            'fields' => [
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
                'button_2' => ['type' => 'button', 'label' => 'components.fields.button'],
                'button_3' => ['type' => 'button', 'label' => 'components.fields.button'],
                'button_4' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'text' => 'components.samples.list_item',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_4' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'text' => 'components.samples.list_item',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_4' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'text' => 'components.samples.list_item',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_4' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'text' => 'components.samples.list_item',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_4' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'text' => 'components.samples.list_item',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_4' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'text' => 'components.samples.list_item',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_4' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
