<?php

/*
 * शुभ्र (Minimal editorial)
 * Magazine layout: off-white paper, very large Devanagari type, strict grid,
 * numbered sections, thin rules, one accent colour, photo-led hero and an
 * offset photo collage. Without photos it stays striking through typography
 * (giant initials, giant date numerals).
 * Fonts (conjunct-safe): Tiro Devanagari Marathi (names, headings, quotes), Mukta (body, labels, numerals).
 */
return [
    'fonts' => 'family=Tiro+Devanagari+Marathi&family=Mukta:wght@200;300;400;600;700',
    'css' => 'resources/css/templates/shubhra.css',

    'palettes' => [
        'shubhra' => [
            'label' => 'White & vermilion', 'label_mr' => 'शुभ्र-शेंदरी',
            'colors' => [
                'bg' => '#fbfaf7', 'paper' => '#f1eee7', 'ink' => '#151515', 'muted' => '#6e6a63',
                'rule' => '#d9d5cc', 'accent' => '#e0442a', 'on-accent' => '#ffffff', 'primary' => '#151515',
            ],
        ],
        'vali' => [
            'label' => 'Sand & charcoal', 'label_mr' => 'वाळू',
            'colors' => [
                'bg' => '#efe7d9', 'paper' => '#e4d8c4', 'ink' => '#2a2825', 'muted' => '#6f665a',
                'rule' => '#cdbfa8', 'accent' => '#a4472a', 'on-accent' => '#fbf6ee', 'primary' => '#2a2825',
            ],
        ],
        'nila' => [
            'label' => 'White & navy', 'label_mr' => 'निळाई',
            'colors' => [
                'bg' => '#ffffff', 'paper' => '#eef1f7', 'ink' => '#0f1d3a', 'muted' => '#5b6680',
                'rule' => '#d6dce8', 'accent' => '#1d4ed8', 'on-accent' => '#ffffff', 'primary' => '#0f1d3a',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'santoor-utsav'],
];
