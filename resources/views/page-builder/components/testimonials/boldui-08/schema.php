<?php

/*
 * Gerado pelo operador de componentes a partir de boldui/testimonials/testimonials_eight (sha1 3c6ff3901f1f).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.testimonials_boldui_08',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.testimonials_title'],
        'testimonials' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'name',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'components.fields.name', 'max' => 160],
                'quote' => ['type' => 'textarea', 'label' => 'components.fields.quote', 'max' => 1000],
                'role' => ['type' => 'text', 'label' => 'components.fields.role', 'max' => 160],
                'text' => ['type' => 'text', 'label' => 'components.fields.text', 'max' => 160],
            ],
            'default' => [
                ['name' => 'components.samples.person_1', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_2', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_3', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_1', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_2', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
                ['name' => 'components.samples.person_3', 'quote' => 'components.samples.testimonial_quote', 'role' => 'components.samples.person_role', 'text' => 'components.samples.short_text'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
