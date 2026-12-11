<?php

/*
 * Gerado pelo operador de componentes a partir de uinel/stats/stats_twenty-eight (sha1 0dbac2beb281).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.social_proof_uinel_stats_28',
    'tags' => ['text', 'button', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.logos_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.note'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_5' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'link' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => ['title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160], 'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'],
            ],
        ],
        'items_2' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => ['title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160], 'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'],
                ['title' => 'components.samples.list_item', 'text' => 'components.samples.list_item'],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'extra_text_3' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_3']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'extra_text_4' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_4']],
        'extra_text_5' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_5']],
        'link' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
        'items_2' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items_2']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
