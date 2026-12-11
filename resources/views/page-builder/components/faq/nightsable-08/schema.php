<?php

/*
 * Gerado pelo operador de componentes a partir de nightsable/faq/faq_eight (sha1 08a6a51e5417).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_nightsable_08',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'questions' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'question',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'question' => ['type' => 'text', 'label' => 'components.fields.question', 'max' => 160],
                'answer' => ['type' => 'textarea', 'label' => 'components.fields.answer', 'max' => 1000],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                ['question' => 'components.samples.faq_question_1', 'answer' => 'components.samples.faq_answer', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['question' => 'components.samples.faq_question_2', 'answer' => 'components.samples.faq_answer', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['question' => 'components.samples.faq_question_3', 'answer' => 'components.samples.faq_answer', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['question' => 'components.samples.faq_question_1', 'answer' => 'components.samples.faq_answer', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['question' => 'components.samples.faq_question_2', 'answer' => 'components.samples.faq_answer', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
                ['question' => 'components.samples.faq_question_3', 'answer' => 'components.samples.faq_answer', 'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
