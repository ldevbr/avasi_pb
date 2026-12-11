<?php

/*
 * Gerado pelo operador de componentes a partir de casper/testimonials/testimonials_one (sha1 67eebfe55aa0).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_casper_01',
    'tags' => ['text', 'button', 'image', 'photos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
        'note' => ['type' => 'text', 'label' => 'components.fields.note', 'max' => 120, 'default' => 'components.samples.note'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], []],
        ],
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
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
            ],
            'default' => [
                ['name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'text' => 'components.samples.list_item', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_2', 'role' => 'components.samples.person_role', 'text' => 'components.samples.list_item', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_3', 'role' => 'components.samples.person_role', 'text' => 'components.samples.list_item', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_1', 'role' => 'components.samples.person_role', 'text' => 'components.samples.list_item', 'quote' => 'components.samples.testimonial_quote'],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
        'note' => ['label' => 'components.elements.note', 'default' => true, 'fields' => ['note']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'extra_text_3' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_3']],
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
