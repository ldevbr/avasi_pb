<?php

/*
 * Gerado pelo operador de componentes a partir de filytreck/navigation/navigation_four (sha1 a5cd845b5645).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.navigation_filytreck_04',
    'tags' => ['text', 'button', 'image', 'colored'],
    'spacing' => 'sm',
    'status' => 'review',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'required' => true, 'default' => 'components.samples.brand'],
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.nav_button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'link' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_2' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_3' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_4' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
    ],
    'elements' => [
        'logo' => ['label' => 'components.elements.logo', 'default' => true, 'fields' => ['logo']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'link' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link']],
        'link_2' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_2']],
        'link_3' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_3']],
        'link_4' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_4']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
