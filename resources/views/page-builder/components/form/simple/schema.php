<?php

return [
    'label' => 'components.items.form_simple',
    'tags' => ['form', 'capture'],
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'default' => 'components.samples.form_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.form_subtitle'],
        'form' => ['type' => 'form', 'label' => 'components.fields.form'],
        'layout' => ['type' => 'select', 'label' => 'components.fields.layout', 'options' => ['stacked' => 'components.options.layout_stacked', 'inline' => 'components.options.layout_inline'], 'default' => 'stacked'],
        'submit' => ['type' => 'text', 'label' => 'components.fields.submit', 'max' => 40, 'required' => true, 'default' => 'components.samples.form_submit'],
    ],
    'elements' => [
        'title' => ['label' => 'components.elements.title', 'default' => true, 'fields' => ['title']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'surface', 'heading' => 'text', 'text' => 'muted', 'surface' => 'bg', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
