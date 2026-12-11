<?php

/*
 * Gerado pelo operador de componentes a partir de vendia/footer/footer_five (sha1 5343807efb32).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.footer_vendia_05',
    'tags' => ['text', 'button', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'required' => true, 'default' => 'components.samples.brand'],
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.footer_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'link' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_2' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_3' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_4' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_5' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
    ],
    'elements' => [
        'logo' => ['label' => 'components.elements.logo', 'default' => true, 'fields' => ['logo']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'link' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link']],
        'link_2' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_2']],
        'link_3' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_3']],
        'link_4' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_4']],
        'link_5' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_5']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
