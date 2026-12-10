<?php

return [
    'label' => 'components.items.footer_simple',
    'tags' => ['text', 'menu'],
    'spacing' => 'md',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'default' => 'components.samples.brand'],
        'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 300, 'default' => 'components.samples.footer_text'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'copyright' => ['type' => 'text', 'label' => 'components.fields.copyright', 'max' => 120, 'default' => 'components.samples.footer_copyright'],
    ],
    'elements' => [
        'text' => ['label' => 'components.elements.text', 'default' => true, 'fields' => ['text']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
    ],
    'colors' => ['background' => 'surface', 'heading' => 'text', 'text' => 'muted', 'accent' => 'primary'],
];
