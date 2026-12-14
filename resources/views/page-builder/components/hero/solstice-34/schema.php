<?php

/*
 * Gerado pelo operador de componentes a partir de solstice/headers/headers_thirty-four (sha1 16e16fc6cb86).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.hero_solstice_34',
    'tags' => ['text', 'button', 'image', 'colored'],
    'spacing' => 'lg',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.hero_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.hero_subtitle'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'image_2' => ['type' => 'image', 'label' => 'components.fields.images'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'image_2' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['image_2']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
