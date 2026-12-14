<?php

/*
 * Gerado pelo operador de componentes a partir de solstice/headers/headers_nineteen (sha1 194c7cbabd0e).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.hero_solstice_19',
    'tags' => ['text', 'button', 'image', 'colored'],
    'spacing' => 'lg',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.hero_title_start'],
        'title_highlight' => ['type' => 'text', 'label' => 'components.fields.title_highlight', 'max' => 60, 'default' => 'components.samples.hero_title_highlight'],
        'title_end' => ['type' => 'text', 'label' => 'components.fields.title_end', 'max' => 80, 'default' => 'components.samples.hero_title_end'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.hero_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.short_text'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'image_2' => ['type' => 'image', 'label' => 'components.fields.images'],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'image_2' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['image_2']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
