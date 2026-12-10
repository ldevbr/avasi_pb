<?php

return [
    'label' => 'components.items.cta_banner',
    'tags' => ['colored', 'button'],
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.cta_title'],
        'text' => ['type' => 'textarea', 'label' => 'components.fields.text', 'max' => 300, 'default' => 'components.samples.cta_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
    ],
    'elements' => [
        'text' => ['label' => 'components.elements.text', 'default' => true, 'fields' => ['text']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
