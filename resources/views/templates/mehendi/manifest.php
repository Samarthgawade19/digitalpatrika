<?php

/*
 * मेंदी (Bridal henna lace)
 * The page is a bride's mehndi design: very fine henna linework (mandalas, कोयरी paisleys, lattice,
 * dotted rows, scalloped lace edges) drawn over ivory paper, or reversed as ivory lace on deep maroon.
 * The hero photo sits in the heart of a large mandala; photos get lace rings, sections get bangle-band dividers.
 * Palette keys: ground / ground-deep = paper, panel = card paper, line / line-deep = henna ink,
 * wash = faint henna tint inside petals, accent = gold / rose highlight, text, accent-text = text on accent.
 * Fonts (conjunct-safe): Kalam (names, headings: hand-drawn like henna), Tiro Devanagari Marathi (shloka), Mukta (body).
 */
return [
    'fonts' => 'family=Kalam:wght@400;700&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;500;600',
    'css' => 'resources/css/templates/mehendi.css',

    'palettes' => [
        'mendi' => [
            'label' => 'Henna on ivory', 'label_mr' => 'मेंदी',
            'colors' => [
                'primary' => '#7a2f14', 'accent' => '#b8862f',
                'ground' => '#fbf3e3', 'ground-deep' => '#f1e0c2', 'panel' => '#fffaf0',
                'line' => '#8a3a18', 'line-deep' => '#5c210b', 'wash' => '#f0d5b4',
                'text' => '#4a2412', 'accent-text' => '#fffaf0',
            ],
        ],
        'lal-mendi' => [
            'label' => 'Ivory lace on maroon', 'label_mr' => 'लाल मेंदी',
            'colors' => [
                'primary' => '#5e0f1c', 'accent' => '#e0b45c',
                'ground' => '#681526', 'ground-deep' => '#3e0812', 'panel' => '#550f1e',
                'line' => '#f4dfbd', 'line-deep' => '#fff4de', 'wash' => '#842538',
                'text' => '#fbebd2', 'accent-text' => '#3e0812',
            ],
        ],
        'haldi-mendi' => [
            'label' => 'Henna on turmeric', 'label_mr' => 'हळदी मेंदी',
            'colors' => [
                'primary' => '#7a2a10', 'accent' => '#b0281e',
                'ground' => '#f6cd5c', 'ground-deep' => '#e9ad2c', 'panel' => '#fff1c4',
                'line' => '#7d2c0f', 'line-deep' => '#561a05', 'wash' => '#f2bb48',
                'text' => '#4b1a06', 'accent-text' => '#fff4d6',
            ],
        ],
    ],

    'demo' => ['music' => 'santoor-utsav'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'envelope', 'panel' => 'primary', 'trim' => 'accent', 'ink' => 'panel'],
];
