<?php

/*
 * Gerado pelo operador de componentes a partir de bendis/faq/faq_four (sha1 0083ab47ebad).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_bendis_04',
    'tags' => ['text', 'colored'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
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
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
