<?php

/*
 * Gerado pelo operador de componentes a partir de filytreck/headers/headers_one (sha1 638775094b2e).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.hero_filytreck_01',
    'tags' => ['text', 'button', 'image', 'photos'],
    'spacing' => 'lg',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.hero_title_start'],
        'title_highlight' => ['type' => 'text', 'label' => 'components.fields.title_highlight', 'max' => 60, 'default' => 'components.samples.hero_title_highlight'],
        'title_end' => ['type' => 'text', 'label' => 'components.fields.title_end', 'max' => 80, 'default' => 'components.samples.hero_title_end'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'extra_text' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.short_text'],
        'extra_text_2' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], []],
        ],
    ],
    'elements' => [
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
