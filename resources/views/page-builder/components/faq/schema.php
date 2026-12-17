<?php

/*
 * FAQ: questions and answers.
 */
return [
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.faq_subtitle'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']]],
        'questions' => [
            'type' => 'repeater',
            'label' => 'components.fields.questions',
            'item_label' => 'question',
            'min' => 1,
            'max' => 15,
            'fields' => [
                'question' => ['type' => 'text', 'label' => 'components.fields.question', 'max' => 160, 'required' => true],
                'answer' => ['type' => 'textarea', 'label' => 'components.fields.answer', 'max' => 1000, 'required' => true],
            ],
            'default' => [
                ['question' => 'components.samples.faq_question_1', 'answer' => 'components.samples.faq_answer'],
                ['question' => 'components.samples.faq_question_2', 'answer' => 'components.samples.faq_answer'],
                ['question' => 'components.samples.faq_question_3', 'answer' => 'components.samples.faq_answer'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => false, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => false, 'fields' => ['subtitle']],
        'button' => ['label' => 'components.elements.button', 'default' => false, 'fields' => ['button']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
