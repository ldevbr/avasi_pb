<?php

/*
 * Gerado pelo operador de componentes a partir de vista/faq/faq_eleven (sha1 f8411fc0885e).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_vista_11',
    'tags' => ['text', 'button'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.faq_subtitle'],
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
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_5' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_6' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                [
                    'question' => 'components.samples.faq_question_1',
                    'answer' => 'components.samples.faq_answer',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'extra_text_5' => 'components.samples.extra_text',
                    'extra_text_6' => 'components.samples.extra_text',
                ],
                [
                    'question' => 'components.samples.faq_question_2',
                    'answer' => 'components.samples.faq_answer',
                    'extra_text' => 'components.samples.extra_text',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'extra_text_5' => 'components.samples.extra_text',
                    'extra_text_6' => 'components.samples.extra_text',
                ],
            ],
        ],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'text', 'heading' => 'bg', 'text' => 'border', 'surface' => 'muted', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
