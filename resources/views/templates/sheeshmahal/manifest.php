<?php

/*
 * शीशमहाल (Sheesh Mahal, mirror palace)
 * A palace room of thikri (थिकरी) mirror mosaic: dark jewel-tone walls covered in faceted mirror pieces
 * that glint, cusped (multifoil) jharokha arches inlaid with mirror facets, hanging glass lanterns
 * (कंदील) and twinkling reflections.
 * Palette keys: wall / wall-deep = the jewel-tone wall, glass / glass-light = coloured glass,
 * mirror / mirror-light / mirror-dark = the mirror pieces (silver or gold), gold = fine metal lines,
 * ink = text on mirror surfaces, text = body text on the wall.
 * Fonts (conjunct-safe): Laila (names, headings, dates), Tiro Devanagari Marathi (shloka, tagline), Mukta (body).
 */
return [
    'fonts' => 'family=Laila:wght@500;600;700&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;500;600',
    'css' => 'resources/css/templates/sheeshmahal.css',

    'palettes' => [
        'neelam' => [
            'label' => 'Sapphire & silver mirrors', 'label_mr' => 'नीलम',
            'colors' => [
                'primary' => '#122a66', 'accent' => '#dfe6f2',
                'wall' => '#122a66', 'wall-deep' => '#050c26', 'glass' => '#2f64d6', 'glass-light' => '#8fb4ff',
                'mirror' => '#c9d3e4', 'mirror-light' => '#ffffff', 'mirror-dark' => '#6f7c96',
                'gold' => '#e2c37a', 'ink' => '#0d1d4a', 'text' => '#eef2fb',
            ],
        ],
        'manik' => [
            'label' => 'Ruby & gold mirrors', 'label_mr' => 'माणिक',
            'colors' => [
                'primary' => '#6a0d22', 'accent' => '#f0cf86',
                'wall' => '#6a0d22', 'wall-deep' => '#24030b', 'glass' => '#d8314f', 'glass-light' => '#ff9aa9',
                'mirror' => '#eccb85', 'mirror-light' => '#fff8e0', 'mirror-dark' => '#9c7634',
                'gold' => '#f3d48c', 'ink' => '#4a0716', 'text' => '#fdf0e2',
            ],
        ],
        'panna' => [
            'label' => 'Emerald & silver mirrors', 'label_mr' => 'पन्ना',
            'colors' => [
                'primary' => '#0b4a36', 'accent' => '#dbe6e2',
                'wall' => '#0b4a36', 'wall-deep' => '#021a11', 'glass' => '#1fa070', 'glass-light' => '#8fe8c4',
                'mirror' => '#cdd8d6', 'mirror-light' => '#ffffff', 'mirror-dark' => '#6e807c',
                'gold' => '#e0c47c', 'ink' => '#063325', 'text' => '#eef7f3',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'shehnai-mangal'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'doors', 'panel' => 'wall', 'trim' => 'mirror-light', 'ink' => 'text'],
];
