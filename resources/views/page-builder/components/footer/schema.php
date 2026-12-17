<?php

/*
 * Footer: brand, a short sentence, up to three site menus and copyright.
 */
return [
    'spacing' => 'md',
    'fields' => [
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'default' => 'components.samples.brand'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 300, 'default' => 'components.samples.footer_text'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'menu_2' => ['type' => 'menu', 'label' => 'components.fields.menu_2'],
        'menu_3' => ['type' => 'menu', 'label' => 'components.fields.menu_3'],
        'copyright' => ['type' => 'text', 'label' => 'components.fields.copyright', 'max' => 120, 'default' => 'components.samples.footer_copyright'],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 160, 'default' => 'components.samples.extra_text'],
    ],
    'elements' => [
        'logo' => ['label' => 'components.elements.logo', 'default' => false, 'fields' => ['logo']],
        'subtitle' => ['label' => 'components.elements.text', 'default' => true, 'fields' => ['subtitle']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu', 'menu_2', 'menu_3']],
        'note' => ['label' => 'components.elements.note', 'default' => false, 'fields' => ['note']],
    ],
    'colors' => ['background' => 'surface', 'heading' => 'text', 'text' => 'muted', 'accent' => 'primary'],
];
