<?php

/*
 * Gerado pelo operador de componentes a partir de asitrastudio/faq/faq_eight (sha1 f3dd166f4063).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_asitrastudio_08',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'questions' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'extra_text',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'question' => ['type' => 'text', 'label' => 'components.fields.question', 'max' => 160],
                'answer' => ['type' => 'textarea', 'label' => 'components.fields.answer', 'max' => 1000],
            ],
            'default' => [
                ['extra_text' => 'components.samples.short_text', 'question' => 'components.samples.faq_question_1', 'answer' => 'components.samples.faq_answer'],
                ['extra_text' => 'components.samples.short_text', 'question' => 'components.samples.faq_question_2', 'answer' => 'components.samples.faq_answer'],
                ['extra_text' => 'components.samples.short_text', 'question' => 'components.samples.faq_question_3', 'answer' => 'components.samples.faq_answer'],
                ['extra_text' => 'components.samples.short_text', 'question' => 'components.samples.faq_question_1', 'answer' => 'components.samples.faq_answer'],
                ['extra_text' => 'components.samples.short_text', 'question' => 'components.samples.faq_question_2', 'answer' => 'components.samples.faq_answer'],
                ['extra_text' => 'components.samples.short_text', 'question' => 'components.samples.faq_question_3', 'answer' => 'components.samples.faq_answer'],
            ],
        ],
    ],
    'elements' => [
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
