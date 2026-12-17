<?php

/*
 * Call to action: closes a section or the page with one clear next step.
 */
return [
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.cta_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.cta_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'background' => ['type' => 'image', 'label' => 'components.fields.background_image'],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.note'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 1,
            'max' => 6,
            'fields' => [
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 80, 'required' => true],
            ],
            'default' => [
                ['text' => 'components.samples.list_item'],
                ['text' => 'components.samples.list_item'],
                ['text' => 'components.samples.list_item'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => false, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => false, 'fields' => ['secondary_button']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'background' => ['label' => 'components.elements.background_image', 'default' => false, 'fields' => ['background']],
        'note' => ['label' => 'components.elements.note', 'default' => false, 'fields' => ['note']],
        'items' => ['label' => 'components.elements.items', 'default' => false, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'surface', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
