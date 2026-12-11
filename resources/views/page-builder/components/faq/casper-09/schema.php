<?php

/*
 * Gerado pelo operador de componentes a partir de casper/faq/faq_nine (sha1 87caeafcabaf).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_casper_09',
    'tags' => ['text', 'photos'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.faq_subtitle'],
        'images' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'min' => 0,
            'max' => 12,
            'fields' => ['image' => ['type' => 'image', 'label' => 'components.fields.image']],
            'default' => [[], []],
        ],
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
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'images' => ['label' => 'components.elements.images', 'default' => true, 'fields' => ['images']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
