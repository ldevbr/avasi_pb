<?php

return [
    'navigation' => 'Theme',
    'subheading' => 'Blocks only use these variables. Changing them here restyles the whole site at once, including published pages.',
    'colors' => [
        'primary' => 'Primary',
        'on-primary' => 'Text on primary',
        'secondary' => 'Secondary',
        'bg' => 'Background',
        'surface' => 'Surface',
        'text' => 'Text',
        'muted' => 'Muted text',
        'border' => 'Border',
    ],
    'fonts' => [
        'system' => 'System font',
    ],
    'sections' => [
        'colors' => 'Colors',
        'colors_description' => 'Eight colors; lighter and darker tones are derived from them.',
        'typography' => 'Typography',
        'shape' => 'Shape',
        'preview' => 'Preview',
        'css' => 'CSS generated for this site',
        'css_description' => 'The site CSS is compiled once; only this block changes per site.',
    ],
    'fields' => [
        'heading_font' => 'Headings',
        'body_font' => 'Body',
        'scale' => 'Size scale',
        'radius' => 'Corner radius',
        'buttons' => 'Buttons',
    ],
    'scales' => [
        'compact' => 'Compact',
        'normal' => 'Normal',
        'wide' => 'Wide',
    ],
    'radii' => [
        'square' => 'Square',
        'soft' => 'Soft',
        'rounded' => 'Rounded',
        'pill' => 'Pill',
    ],
    'buttons' => [
        'solid' => 'Solid',
        'outline' => 'Outline',
        'shadow' => 'Shadow',
    ],
    'preview' => [
        'badge' => 'New',
        'title' => 'This is how headings look',
        'text' => 'And this is how text and buttons look with the current theme.',
        'primary_button' => 'Primary button',
        'secondary_button' => 'Secondary',
        'card' => 'Card on surface',
    ],
    'actions' => [
        'save' => 'Save theme',
        'reset' => 'Restore default',
        'reset_heading' => 'Restore default theme',
        'reset_description' => 'Colors, fonts and shapes go back to the default on the whole site.',
    ],
    'notifications' => [
        'saved' => 'Theme saved.',
        'reset' => 'Default theme restored.',
    ],
    'validation' => [
        'color' => 'Enter a color in the #RRGGBB format.',
        'choice' => 'Choose one of the options.',
    ],
];
