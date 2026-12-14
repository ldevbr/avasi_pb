<?php

/*
 * Gerado pelo operador de componentes a partir de gradia/pricing/pricing_nine (sha1 0634abc2ce04).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.pricing_gradia_09',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.pricing_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.pricing_subtitle'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.short_text'],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'link' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['button' => ['type' => 'button', 'label' => 'components.fields.button'], 'button_2' => ['type' => 'button', 'label' => 'components.fields.button']],
            'default' => [
                ['button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']], 'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
            ],
        ],
        'plans' => [
            'type' => 'repeater',
            'label' => 'components.fields.plans',
            'min' => 1,
            'max' => 12,
            'fields' => ['features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000]],
            'default' => [
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
                ['features' => 'components.samples.plan_features'],
            ],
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
        'items_3' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text', 'extra_text_2' => 'components.samples.extra_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text', 'extra_text_2' => 'components.samples.extra_text'],
                ['title' => 'components.samples.short_text', 'text' => 'components.samples.short_text', 'extra_text' => 'components.samples.short_text', 'extra_text_2' => 'components.samples.extra_text'],
            ],
        ],
        'items_4' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => ['text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160]],
            'default' => [['text' => 'components.samples.short_text'], ['text' => 'components.samples.short_text']],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'link' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
        'items_2' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items_2']],
        'items_3' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items_3']],
        'items_4' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items_4']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
