<?php

/*
 * Gerado pelo operador de componentes a partir de shopky/faq/faq_five (sha1 fe3e4b8ff910).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_shopky_05',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.faq_subtitle'],
        'questions' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'question',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'question' => ['type' => 'text', 'label' => 'components.fields.question', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button' => ['type' => 'button', 'label' => 'components.fields.button'],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'answer' => ['type' => 'textarea', 'label' => 'components.fields.answer', 'max' => 1000],
                'button_2' => ['type' => 'button', 'label' => 'components.fields.button'],
                'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'button_3' => ['type' => 'button', 'label' => 'components.fields.button'],
            ],
            'default' => [
                [
                    'question' => 'components.samples.faq_question_1',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_2' => 'components.samples.extra_text',
                    'answer' => 'components.samples.faq_answer',
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
                [
                    'question' => 'components.samples.faq_question_2',
                    'extra_text' => 'components.samples.extra_text',
                    'button' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_2' => 'components.samples.extra_text',
                    'answer' => 'components.samples.faq_answer',
                    'button_2' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                    'button_3' => ['text' => 'components.samples.link', 'link' => ['type' => 'none']],
                ],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
