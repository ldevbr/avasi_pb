<?php

/*
 * Gerado pelo operador de componentes a partir de solstice/footer/footer_thirty-five (sha1 6dba32824308).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.footer_solstice_35',
    'tags' => ['text', 'button', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'required' => true, 'default' => 'components.samples.brand'],
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.footer_text'],
        'menu' => ['type' => 'menu', 'label' => 'components.fields.menu'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'secondary_button' => ['type' => 'button', 'label' => 'components.fields.secondary_button', 'default' => ['text' => 'components.samples.secondary_button', 'link' => ['type' => 'none']]],
        'link' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.short_text'],
        'link_2' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'link_3' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_4' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'link_5' => ['type' => 'button', 'label' => 'components.fields.link', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'copyright' => ['type' => 'text', 'label' => 'components.fields.copyright', 'max' => 160, 'default' => 'components.samples.footer_copyright'],
        'items' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'text',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
                'button_2' => ['type' => 'button', 'label' => 'components.fields.button'],
                'button_3' => ['type' => 'button', 'label' => 'components.fields.button'],
                'button_4' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'text' => 'components.samples.short_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_4' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'text' => 'components.samples.short_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'button_4' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'logo' => ['label' => 'components.elements.logo', 'default' => true, 'fields' => ['logo']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'menu' => ['label' => 'components.elements.menu', 'default' => true, 'fields' => ['menu']],
        'secondary_button' => ['label' => 'components.elements.secondary_button', 'default' => true, 'fields' => ['secondary_button']],
        'link' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'link_2' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_2']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'link_3' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_3']],
        'link_4' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_4']],
        'link_5' => ['label' => 'components.elements.link', 'default' => true, 'fields' => ['link_5']],
        'copyright' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['copyright']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
