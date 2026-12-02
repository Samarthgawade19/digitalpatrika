<?php

/*
 * पारंपरिक (Traditional Marathi)
 * Full-screen video/photo hero with toran + invocation, bold Devanagari names,
 * bride | photo | groom introduction, colourful कार्यक्रम panels, black footer.
 */
return [
    // Baloo 2: bold names; Laila: headings; Tiro: shloka; Mukta: body.
    // (Yatra One, Amita, Kurale and Martel were rejected: they break Marathi conjuncts like द्र, क्ष, ज्ञ.)
    'fonts' => 'family=Baloo+2:wght@700;800&family=Laila:wght@600;700&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;600',
    'css' => 'resources/css/templates/paramparik.css',

    'palettes' => [
        'kunku' => [
            'label' => 'Kunku red', 'label_mr' => 'कुंकू लाल',
            'colors' => [
                'primary' => '#b3123f', 'accent' => '#d4a12f', 'soft' => '#f06b8c', 'bg' => '#ffffff',
                'text' => '#3a2a24', 'dark' => '#2a0d14',
                'ev1' => '#f7e600', 'ev1-text' => '#5a1020', 'ev2' => '#c8102e', 'ev2-text' => '#ffffff', 'ev3' => '#5b0a45', 'ev3-text' => '#ffffff',
            ],
        ],
        'haldi' => [
            'label' => 'Haldi & green', 'label_mr' => 'हळद-हिरवा',
            'colors' => [
                'primary' => '#1f6b3a', 'accent' => '#e8a317', 'soft' => '#f2b134', 'bg' => '#fffdf5',
                'text' => '#2f2a1e', 'dark' => '#0f2a17',
                'ev1' => '#ffd23f', 'ev1-text' => '#3b2a00', 'ev2' => '#1f6b3a', 'ev2-text' => '#ffffff', 'ev3' => '#c2410c', 'ev3-text' => '#ffffff',
            ],
        ],
        'mor' => [
            'label' => 'Peacock', 'label_mr' => 'मोरपंखी',
            'colors' => [
                'primary' => '#0b5d6b', 'accent' => '#c99a2e', 'soft' => '#2aa198', 'bg' => '#fbfaf6',
                'text' => '#1f2a2e', 'dark' => '#06262c',
                'ev1' => '#0e7c86', 'ev1-text' => '#ffffff', 'ev2' => '#1b3a6b', 'ev2-text' => '#ffffff', 'ev3' => '#6d2e7a', 'ev3-text' => '#ffffff',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'shehnai-mangal'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'doors', 'panel' => 'dark', 'trim' => 'accent', 'ink' => 'bg'],
];
