<?php

/*
 * Gerado pelo operador de componentes a partir de asitrastudio/features/features_eleven (sha1 342d1f7df614).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_asitrastudio_11',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'benefits' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 1,
            'max' => 12,
            'fields' => ['title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160], 'button' => ['type' => 'button', 'label' => 'components.fields.button']],
            'default' => [
                ['title' => 'components.samples.benefit_1', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['title' => 'components.samples.benefit_2', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['title' => 'components.samples.benefit_3', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
