<?php

/*
 * Gerado pelo operador de componentes a partir de suncealand/faq/faq_four (sha1 50c8ab21ef65).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.faq_suncealand_04',
    'tags' => ['text'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'badge' => ['type' => 'text', 'label' => 'components.fields.badge', 'max' => 40, 'default' => 'components.samples.badge'],
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.faq_title'],
        'subtitle' => ['type' => 'text', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.faq_subtitle'],
        'questions' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'question',
            'min' => 1,
            'max' => 12,
            'fields' => [
                'question' => ['type' => 'text', 'label' => 'components.fields.question', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'answer' => ['type' => 'textarea', 'label' => 'components.fields.answer', 'max' => 1000],
                'extra_text_2' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_3' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
                'extra_text_4' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                [
                    'question' => 'components.samples.faq_question_1',
                    'extra_text' => 'components.samples.extra_text',
                    'answer' => 'components.samples.faq_answer',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                ],
                [
                    'question' => 'components.samples.faq_question_2',
                    'extra_text' => 'components.samples.extra_text',
                    'answer' => 'components.samples.faq_answer',
                    'extra_text_2' => 'components.samples.extra_text',
                    'extra_text_3' => 'components.samples.extra_text',
                    'extra_text_4' => 'components.samples.extra_text',
                ],
            ],
        ],
        'stats' => [
            'type' => 'repeater',
            'label' => 'components.fields.items',
            'item_label' => 'value',
            'min' => 0,
            'max' => 12,
            'fields' => [
                'value' => ['type' => 'text', 'label' => 'components.fields.value', 'max' => 160],
                'label' => ['type' => 'text', 'label' => 'components.fields.label', 'max' => 160],
                'extra_text' => ['type' => 'text', 'label' => 'components.fields.extra_text', 'max' => 160],
            ],
            'default' => [
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label', 'extra_text' => 'components.samples.extra_text'],
                ['value' => 'components.samples.stat_value', 'label' => 'components.samples.stat_label', 'extra_text' => 'components.samples.extra_text'],
            ],
        ],
    ],
    'elements' => [
        'badge' => ['label' => 'components.elements.badge', 'default' => true, 'fields' => ['badge']],
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'stats' => ['label' => 'components.elements.stats', 'default' => true, 'fields' => ['stats']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
