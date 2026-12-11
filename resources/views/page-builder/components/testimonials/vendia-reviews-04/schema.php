<?php

/*
 * Gerado pelo operador de componentes a partir de vendia/reviews/reviews_four (sha1 dc33dd1db8f3).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_vendia_reviews_04',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.section_subtitle'],
        'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160, 'default' => 'components.samples.extra_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'stats' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'value',
            'min' => 0,
            'max' => 12,
            'fields' => ['value' => ['type' => 'text', 'label' => 'components.fields.value', 'max' => 160], 'label' => ['type' => 'text', 'label' => 'components.fields.label', 'max' => 160]],
            'default' => [
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label'],
            ],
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
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
            ],
            'default' => [
                ['name' => 'components.samples.person_1', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_2', 'quote' => 'components.samples.testimonial_quote'],
                ['name' => 'components.samples.person_3', 'quote' => 'components.samples.testimonial_quote'],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'extra_text' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text']],
        'extra_text_2' => ['label' => 'components.elements.extra_text', 'default' => true, 'fields' => ['extra_text_2']],
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
