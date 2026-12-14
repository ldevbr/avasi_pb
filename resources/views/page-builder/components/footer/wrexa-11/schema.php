<?php

/*
 * Gerado pelo operador de componentes a partir de wrexa/footer/footer_eleven (sha1 e28b40ed2058).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.footer_wrexa_11',
    'tags' => ['text', 'button', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'required' => true, 'default' => 'components.samples.brand'],
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'link' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.short_text'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'link_2' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_3' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_4' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'link_5' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'copyright' => ['type' => 'text', 'label' => 'components.fields.copyright', 'max' => 160, 'default' => 'components.samples.footer_copyright'],
        'extra_text_4' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
    ],
    'elements' => [
        'logo' => ['label' => 'components.elements.logo', 'default' => true, 'fields' => ['logo']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'link' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'link_2' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_2']],
        'link_3' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_3']],
        'link_4' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_4']],
        'extra_text_3' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_3']],
        'link_5' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_5']],
        'copyright' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['copyright']],
        'extra_text_4' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_4']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
