<?php

/*
 * Gerado pelo operador de componentes a partir de flow/faq/faq_twenty-eight (sha1 c2720491e503).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_flow_28',
    'tags' => ['text', 'button', 'colored'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.short_text'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'questions' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'question',
            'min' => 1,
            'max' => 12,
            'fields' => ['question' => ['type' => 'text', 'label' => 'components.fields.question', 'max' => 160], 'answer' => ['type' => 'textarea', 'label' => 'components.fields.answer', 'max' => 1000]],
            'default' => [
                ['question' => 'components.samples.faq_question_1', 'answer' => 'components.samples.faq_answer'],
                ['question' => 'components.samples.faq_question_2', 'answer' => 'components.samples.faq_answer'],
                ['question' => 'components.samples.faq_question_3', 'answer' => 'components.samples.faq_answer'],
                ['question' => 'components.samples.faq_question_1', 'answer' => 'components.samples.faq_answer'],
                ['question' => 'components.samples.faq_question_2', 'answer' => 'components.samples.faq_answer'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
    ],
    'colors' => ['background' => 'primary', 'heading' => 'on-primary', 'text' => 'on-primary', 'surface' => 'secondary', 'accent' => 'on-primary', 'button_bg' => 'on-primary', 'button_text' => 'primary'],
];
