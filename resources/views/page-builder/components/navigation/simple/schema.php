<?php

return [
    'label' => 'components.items.navigation_simple',
    'tags' => ['logo', 'menu', 'button'],
    'spacing' => 'sm',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'default' => 'components.samples.brand'],
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.nav_button', 'link' => ['type' => 'none']]],
    ],
    'elements' => [
        'logo' => ['label' => 'components.elements.logo', 'default' => false, 'fields' => ['logo']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
        'button' => ['label' => 'components.elements.button', 'default' => true, 'fields' => ['button']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'accent' => 'primary', 'surface' => 'bg', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
