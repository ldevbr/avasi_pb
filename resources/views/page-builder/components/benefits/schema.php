<?php

/*
 * Benefits: reasons to choose the offer, each with icon, title, text and an
 * optional picture.
 */
return [
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.benefits_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'columns' => ['type' => 'select', 'label' => 'components.fields.columns', 'options' => ['2' => 'components.options.columns_2', '3' => 'components.options.columns_3', '4' => 'components.options.columns_4'], 'default' => '3'],
        'benefits' => [
            'type' => 'repeater',
            'label' => 'components.fields.benefits',
            'item_label' => 'title',
            'min' => 1,
            'max' => 8,
            'fields' => [
                'icon' => ['type' => 'text', 'label' => 'components.fields.icon', 'max' => 4],
                'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 60, 'required' => true],
                'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 240],
                'image' => ['type' => 'image', 'label' => 'components.fields.image'],
            ],
            'default' => [
                ['icon' => '⚡', 'title' => 'components.samples.benefit_1', 'text' => 'components.samples.benefit_text'],
                ['icon' => '✓', 'title' => 'components.samples.benefit_2', 'text' => 'components.samples.benefit_text'],
                ['icon' => '★', 'title' => 'components.samples.benefit_3', 'text' => 'components.samples.benefit_text'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => false, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'button' => ['label' => 'components.elements.button', 'default' => false, 'fields' => ['button']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'icons' => ['label' => 'components.elements.icons', 'default' => true],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
