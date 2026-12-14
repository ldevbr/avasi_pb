<?php

/*
 * Gerado pelo operador de componentes a partir de solstice/features/features_fifteen (sha1 0bdd4928edaf).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_solstice_15',
    'tags' => ['text', 'button', 'image', 'colored'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'benefits' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'title',
            'min' => 1,
            'max' => 12,
            'fields' => ['title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 160]],
            'default' => [['title' => 'components.samples.benefit_1'], ['title' => 'components.samples.benefit_2']],
        ],
    ],
    'elements' => [
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
