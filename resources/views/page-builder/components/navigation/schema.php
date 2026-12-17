<?php

/*
 * Navigation: brand or logo, the site menu and up to two buttons.
 */
return [
    'spacing' => 'sm',
    'fields' => [
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'default' => 'components.samples.brand'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.nav_button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
    ],
    'elements' => [
        'logo' => ['label' => 'components.elements.logo', 'default' => false, 'fields' => ['logo']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
        'button' => ['label' => 'components.elements.button', 'default' => true, 'fields' => ['button']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => false, 'fields' => ['secondary_button']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'bg', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
