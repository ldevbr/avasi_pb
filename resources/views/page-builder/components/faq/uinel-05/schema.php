<?php

/*
 * Gerado pelo operador de componentes a partir de uinel/faq/faq_five (sha1 6d5ef6580354).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_uinel_05',
    'tags' => ['text', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'image' => ['type' => 'image', 'label' => 'components.fields.image'],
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
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'image' => ['label' => 'components.elements.image', 'default' => true, 'fields' => ['image']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
