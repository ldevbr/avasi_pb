<?php

/*
 * Gerado pelo operador de componentes a partir de casper/testimonials/testimonials_eleven (sha1 bc5e279bc062).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_casper_11',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'image_2' => ['type' => 'image', 'label' => 'components.fields.images'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'image_3' => ['type' => 'image', 'label' => 'components.fields.images'],
        'extra_text_3' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'image_4' => ['type' => 'image', 'label' => 'components.fields.images'],
        'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.short_text'],
        'extra_text_5' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_6' => ['type' => 'textarea', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'avatar' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'avatar_2' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'text_2' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'avatar_3' => ['type' => 'image', 'label' => 'components.fields.avatar'],
                'text_3' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                [
                    'name' => 'components.samples.person_1',
                    'role' => 'components.samples.person_role',
                    'quote' => 'components.samples.testimonial_quote',
                    'text' => 'components.samples.short_text',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                ],
                [
                    'name' => 'components.samples.person_2',
                    'role' => 'components.samples.person_role',
                    'quote' => 'components.samples.testimonial_quote',
                    'text' => 'components.samples.short_text',
                    'text_2' => 'components.samples.list_item',
                    'text_3' => 'components.samples.list_item',
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'image_2' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['image_2']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'image_3' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['image_3']],
        'extra_text_3' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_3']],
        'image_4' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['image_4']],
        'extra_text_4' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_4']],
        'extra_text_5' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_5']],
        'extra_text_6' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_6']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
