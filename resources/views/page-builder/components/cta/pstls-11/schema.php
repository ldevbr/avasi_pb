<?php

/*
 * Gerado pelo operador de componentes a partir de pstls/call-to-action/call-to-action_eleven (sha1 8fbe92f1704d).
 * Em revisão: remova a linha 'status' => 'review' para publicar na loja.
 */

return [
    'label' => 'components-generated.items.cta_pstls_11',
    'tags' => ['text', 'button', 'image'],
    'spacing' => 'md',
    'status' => 'review',
    'fields' => [
        'title' => ['type' => 'text', 'label' => 'components.fields.title', 'max' => 120, 'required' => true, 'default' => 'components.samples.cta_title'],
        'subtitle' => ['type' => 'textarea', 'label' => 'components.fields.subtitle', 'max' => 300, 'default' => 'components.samples.cta_text'],
        'button' => ['type' => 'button', 'label' => 'components.fields.button', 'default' => ['text' => 'components.samples.button', 'link' => ['type' => 'none']]],
        'background' => ['type' => 'image', 'label' => 'components.fields.background_image'],
    ],
    'elements' => [
        'subtitle' => ['label' => 'components.elements.subtitle', 'default' => true, 'fields' => ['subtitle']],
        'background' => ['label' => 'components.elements.background_image', 'default' => true, 'fields' => ['background']],
    ],
    'colors' => ['background' => 'bg', 'heading' => 'text', 'text' => 'muted', 'surface' => 'surface', 'accent' => 'primary', 'button_bg' => 'primary', 'button_text' => 'on-primary'],
];
