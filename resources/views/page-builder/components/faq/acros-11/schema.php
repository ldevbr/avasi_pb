<?php

/*
 * Gerado pelo operador de componentes a partir de acros/faq/faq_eleven (sha1 9de62541300e).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_acros_11',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.faq_subtitle'],
        'questions' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'question',
            'min' => 1,
            'max' => 12,
            'fields' => ['features' => ['type' => 'textarea', 'label' => 'components.fields.features', 'max' => 1000], 'question' => ['type' => 'text', 'label' => 'components.fields.question', 'max' => 160]],
            'default' => [
                ['features' => 'components.samples.list_lines', 'question' => 'components.samples.faq_question_1'],
                ['features' => 'components.samples.list_lines', 'question' => 'components.samples.faq_question_2'],
                ['features' => 'components.samples.list_lines', 'question' => 'components.samples.faq_question_3'],
                ['features' => 'components.samples.list_lines', 'question' => 'components.samples.faq_question_1'],
                ['features' => 'components.samples.list_lines', 'question' => 'components.samples.faq_question_2'],
                ['features' => 'components.samples.list_lines', 'question' => 'components.samples.faq_question_3'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
