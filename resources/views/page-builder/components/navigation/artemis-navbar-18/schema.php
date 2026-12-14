<?php

/*
 * Gerado pelo operador de componentes a partir de artemis/navbar/navbar_eighteen (sha1 f5bbef31ff12).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.navigation_artemis_navbar_18',
    'tags' => ['text', 'button'],
    'spacing' => 'sm',
    'status' => 'review',
    'fields' => [
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.nav_button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
    ],
    'elements' => [
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
