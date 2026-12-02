<?php

/*
 * मंगल (Mangal / Marigold): festive Maharashtrian wedding.
 * Mango-leaf toran with marigold (झेंडू) swags and hanging strands, banana leaves framing
 * the hero, a kalash with swastik, sunburst cream-to-saffron backgrounds, marigold-wreath
 * portraits, "patrika" event cards with bead-garland tops.
 * Fonts (conjunct-safe): Rozha One (names), Laila (headings), Tiro Devanagari Marathi
 * (invocation / shloka / dates), Mukta (body).
 */
return [
    'fonts' => 'family=Rozha+One&family=Laila:wght@600;700&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;600',
    'css' => 'resources/css/templates/mangal.css',

    'palettes' => [
        'kesari' => [
            'label' => 'Saffron', 'label_mr' => 'केशरी',
            'colors' => [
                'primary' => '#b3261e', 'accent' => '#c8901a', 'bg' => '#fff8ec', 'bg2' => '#ffe2b3',
                'text' => '#3d2414', 'muted' => '#7a5a44', 'dark' => '#5a1508', 'sun' => '#ff8f1f',
                'm1' => '#f59e0b', 'm2' => '#ffd23f', 'm3' => '#e8590c', 'leaf' => '#3f8f2f', 'leaf2' => '#1f5f1c',
            ],
        ],
        'haldi' => [
            'label' => 'Turmeric & green', 'label_mr' => 'हळद-हिरवा',
            'colors' => [
                'primary' => '#1d6b33', 'accent' => '#b8860b', 'bg' => '#fffbea', 'bg2' => '#fff0a0',
                'text' => '#2c2a14', 'muted' => '#6b6236', 'dark' => '#123a1d', 'sun' => '#f6b800',
                'm1' => '#fbbf24', 'm2' => '#fff59d', 'm3' => '#f08c00', 'leaf' => '#4a9a32', 'leaf2' => '#22602a',
            ],
        ],
        'kunku' => [
            'label' => 'Vermilion', 'label_mr' => 'कुंकू',
            'colors' => [
                'primary' => '#a3122f', 'accent' => '#c8941f', 'bg' => '#fff5ef', 'bg2' => '#ffd5c4',
                'text' => '#3b1414', 'muted' => '#7a4a44', 'dark' => '#4a0814', 'sun' => '#e0301e',
                'm1' => '#f97316', 'm2' => '#fde047', 'm3' => '#d42a1a', 'leaf' => '#2f7d32', 'leaf2' => '#1b5e20',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'shehnai-mangal'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'curtain', 'panel' => 'primary', 'trim' => 'accent', 'ink' => 'bg'],
];
