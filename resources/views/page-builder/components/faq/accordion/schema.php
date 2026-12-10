<?php

return [
    'label' => 'components.items.faq_accordion',
    'tags' => ['accordion'],
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.faq_subtitle'],
        'items' => [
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
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => false, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary'],
];
