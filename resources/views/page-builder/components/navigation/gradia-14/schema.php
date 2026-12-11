<?php

/*
 * Gerado pelo operador de componentes a partir de gradia/navigation/navigation_fourteen (sha1 9036c7d5cee6).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.navigation_gradia_14',
    'tags' => ['text', 'button', 'image'],
    'spacing' => 'sm',
    'status' => 'review',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'required' => true, 'default' => 'components.samples.brand'],
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.nav_button', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.note'],
    ],
    'elements' => [
        'logo' => ['label' => 'components.elements.logo', 'default' => true, 'fields' => ['logo']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
