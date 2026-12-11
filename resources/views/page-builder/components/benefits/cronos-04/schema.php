<?php

/*
 * Gerado pelo operador de componentes a partir de cronos/features/features_four (sha1 068b9ba2fe8d).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.benefits_cronos_04',
    'tags' => ['text', 'button', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.benefits_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.benefits_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.note'],
        'extra_text' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_3' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'link' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_5' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'link_2' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'background' => ['type' => 'image', 'label' => 'components.fields.background_image'],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'extra_text_3' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_3']],
        'link' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link']],
        'extra_text_4' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_4']],
        'extra_text_5' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_5']],
        'link_2' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_2']],
        'background' => ['label' => 'components.elements.background_image', 'default' => true, 'fields' => ['background']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
