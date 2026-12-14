<?php

/*
 * Gerado pelo operador de componentes a partir de flaro/call-to-action/call-to-action_eighteen (sha1 e1b88650fc25).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.cta_flaro_18',
    'tags' => ['text', 'button', 'logos', 'colored'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.cta_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.note'],
        'logos' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['logo' => ['type' => 'image', 'label' => 'components.fields.logo'], 'logo_2' => ['type' => 'image', 'label' => 'components.fields.logo'], 'logo_3' => ['type' => 'image', 'label' => 'components.fields.logo']],
            'default' => [[], []],
        ],
    ],
    'elements' => [
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'logos' => ['label' => 'components.elements.logos', 'default' => true, 'fields' => ['logos']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
