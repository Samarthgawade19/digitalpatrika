<?php

/*
 * समई (Lamp glow)
 * A warm, candle-lit devotional page: brass samai lamps and rows of पणत्या with
 * CSS-animated flickering flames, hanging temple bells, golden bokeh light and
 * gold-foil names. Countdown flames, an aarti-thali muhurat plate, a diya timeline for events.
 * Palette keys: bg / bg-2 = the room, card = raised panels, text / muted = copy, hi = highlighted text (gold on dark, deep brown on chandan),
 * brass / brass-light / brass-deep = metalwork, foil-a/b/c = gold-foil text stops,
 * flame / glow = fire, kumkum = small red accents.
 * Fonts (conjunct-safe): Laila (names, headings), Tiro Devanagari Marathi (shloka, message; Sahitya was tried but its old-style श reads oddly), Mukta (details).
 */
return [
    'fonts' => 'family=Laila:wght@500;600;700&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;500;600',
    'css' => 'resources/css/templates/samai.css',

    'palettes' => [
        'pitali' => [
            'label' => 'Brass on brown', 'label_mr' => 'पितळी',
            'colors' => [
                'primary' => '#2a170b', 'accent' => '#d6a548',
                'bg' => '#1c0f07', 'bg-2' => '#3b2010', 'card' => '#2b170b', 'text' => '#f8ead0', 'hi' => '#f5d88a', 'muted' => '#cdb088',
                'brass' => '#c9973a', 'brass-light' => '#f5d88a', 'brass-deep' => '#6e4914',
                'foil-a' => '#b07a22', 'foil-b' => '#f7dc8c', 'foil-c' => '#fff6d6',
                'flame' => '#ff8a1f', 'glow' => '#ffd36e', 'kumkum' => '#c0262f',
            ],
        ],
        'chandan' => [
            'label' => 'Sandalwood', 'label_mr' => 'चंदन',
            'colors' => [
                'primary' => '#6b3d12', 'accent' => '#a8741e',
                'bg' => '#f5e6cb', 'bg-2' => '#e3c08a', 'card' => '#fbf1df', 'text' => '#43270f', 'hi' => '#7a4610', 'muted' => '#7b5a35',
                'brass' => '#b5832c', 'brass-light' => '#e9c46f', 'brass-deep' => '#6b4513',
                'foil-a' => '#6e3f0b', 'foil-b' => '#b07a1f', 'foil-c' => '#d9a643',
                'flame' => '#ff7a12', 'glow' => '#ffc85a', 'kumkum' => '#a51d27',
            ],
        ],
        'raat' => [
            'label' => 'Gold on night', 'label_mr' => 'रात्र',
            'colors' => [
                'primary' => '#0c0907', 'accent' => '#d9ae52',
                'bg' => '#080605', 'bg-2' => '#1d150d', 'card' => '#15100b', 'text' => '#f3e6cc', 'hi' => '#fbe39a', 'muted' => '#bfa57c',
                'brass' => '#d4a84a', 'brass-light' => '#fbe39a', 'brass-deep' => '#6a4a17',
                'foil-a' => '#a87a26', 'foil-b' => '#fbe39a', 'foil-c' => '#fffaf0',
                'flame' => '#ff9330', 'glow' => '#ffdc85', 'kumkum' => '#b42a32',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'shehnai-mangal'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'doors', 'panel' => 'bg', 'trim' => 'brass', 'ink' => 'hi'],
];
