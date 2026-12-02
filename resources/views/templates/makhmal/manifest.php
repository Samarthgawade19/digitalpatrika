<?php

/*
 * मखमल (Makhmal, velvet)
 * The invitation is a luxury velvet box: crushed-velvet walls with a slow sheen and a tone-on-tone
 * debossed damask, cascading pearl strings (मोत्यांच्या माळा) from the top, gold-foil roses and leaves,
 * embossed compartments with foil corners, chandelier sparkles, a gold oval frame with a pearl border
 * for the photo and an ivory satin card for the muhurat.
 * Palette keys: velvet / velvet-deep / sheen = the velvet, gold / gold-light / gold-deep = champagne foil,
 * pearl = pearl colour, ivory + ink = the satin muhurat card, text = body text on velvet.
 * Fonts (conjunct-safe): Rozha One (names, headings; never digits), Laila (dates, numbers),
 * Tiro Devanagari Marathi (shloka, tagline), Mukta (body).
 */
return [
    'fonts' => 'family=Rozha+One&family=Laila:wght@600;700&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;600',
    'css' => 'resources/css/templates/makhmal.css',

    'palettes' => [
        'wine' => [
            'label' => 'Wine velvet & champagne gold', 'label_mr' => 'वाईन मखमल',
            'colors' => [
                'primary' => '#5e0f26', 'accent' => '#dcbc7f',
                'velvet' => '#5e0f26', 'velvet-deep' => '#24040d', 'sheen' => '#a3324f',
                'gold' => '#dcbc7f', 'gold-light' => '#f8e9c4', 'gold-deep' => '#94703a',
                'pearl' => '#f4ede2', 'ivory' => '#fbf4e6', 'ink' => '#4a0b1d', 'text' => '#f7ead5',
            ],
        ],
        'emerald' => [
            'label' => 'Emerald velvet & gold', 'label_mr' => 'पाचू मखमल',
            'colors' => [
                'primary' => '#0f4a36', 'accent' => '#dfbe72',
                'velvet' => '#0f4a36', 'velvet-deep' => '#031c13', 'sheen' => '#2f8064',
                'gold' => '#dfbe72', 'gold-light' => '#f9ebc2', 'gold-deep' => '#93712f',
                'pearl' => '#f2efe6', 'ivory' => '#faf6ea', 'ink' => '#0b3426', 'text' => '#f3ecd8',
            ],
        ],
        'sapphire' => [
            'label' => 'Royal blue velvet & silver-gold', 'label_mr' => 'नीलम मखमल',
            'colors' => [
                'primary' => '#172f72', 'accent' => '#d9cba3',
                'velvet' => '#172f72', 'velvet-deep' => '#060d2b', 'sheen' => '#3d5fb8',
                'gold' => '#d9cba3', 'gold-light' => '#f6f0dd', 'gold-deep' => '#8a7d58',
                'pearl' => '#f1f1f0', 'ivory' => '#f8f6f0', 'ink' => '#13265a', 'text' => '#eef0f6',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'santoor-utsav'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'curtain', 'panel' => 'velvet', 'trim' => 'gold', 'ink' => 'ivory'],
];
