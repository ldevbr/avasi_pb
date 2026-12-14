<?php

/*
 * Gerado pelo operador de componentes a partir de vendia/footer/footer_one (sha1 1106754bd18d).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.footer_vendia_01',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'brand' => ['type' => 'text', 'label' => 'components.fields.brand', 'max' => 60, 'required' => true, 'default' => 'components.samples.brand'],
        'logo' => ['type' => 'image', 'label' => 'components.fields.logo'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.footer_text'],
        'copyright' => ['type' => 'text', 'label' => 'components.fields.copyright', 'max' => 160, 'default' => 'components.samples.footer_copyright'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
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
        'copyright' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['copyright']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'items' => ['label' => 'components.elements.items', 'default' => true, 'fields' => ['items']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
