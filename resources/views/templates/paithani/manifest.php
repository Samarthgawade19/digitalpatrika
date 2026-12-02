<?php

/*
 * पैठणी (Paithani silk)
 * The page is a Paithani saree: a silk body with a moving sheen and gold butti,
 * gold zari borders (kath) running down both edges and across every section,
 * and a pallu of facing peacocks (मोर) and a lotus (कमळ) in the hero and footer.
 * Palette keys: silk / silk-deep / sheen = body of the saree, kath / kath-deep = border colour,
 * zari / zari-light / zari-deep = gold thread, cream + ink = the light muhurat panel.
 * Fonts (conjunct-safe): Rozha One (names, headings), Tiro Devanagari Marathi (shloka, tagline), Mukta (body).
 */
return [
    'fonts' => 'family=Rozha+One&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;500;600',
    'css' => 'resources/css/templates/paithani.css',

    'palettes' => [
        'popati' => [
            'label' => 'Parrot green & rani', 'label_mr' => 'पोपटी-राणी',
            'colors' => [
                'primary' => '#17663a', 'accent' => '#e2b84f',
                'silk' => '#17663a', 'silk-deep' => '#08341d', 'sheen' => '#4fb067',
                'kath' => '#a3124f', 'kath-deep' => '#5c0a2d',
                'zari' => '#e2b84f', 'zari-light' => '#fbe7a6', 'zari-deep' => '#94701f',
                'cream' => '#fff6e2', 'ink' => '#4a0f2a', 'text' => '#fdf3d8',
            ],
        ],
        'jambhali' => [
            'label' => 'Purple & green', 'label_mr' => 'जांभळी',
            'colors' => [
                'primary' => '#5b1a72', 'accent' => '#e6be58',
                'silk' => '#5b1a72', 'silk-deep' => '#270934', 'sheen' => '#a052bd',
                'kath' => '#0f6b48', 'kath-deep' => '#063a27',
                'zari' => '#e6be58', 'zari-light' => '#fcebb0', 'zari-deep' => '#957222',
                'cream' => '#fbf3e4', 'ink' => '#3c0f4d', 'text' => '#fbf1dc',
            ],
        ],
        'kirmiji' => [
            'label' => 'Crimson & gold', 'label_mr' => 'किरमिजी',
            'colors' => [
                'primary' => '#8e1b2b', 'accent' => '#e4b951',
                'silk' => '#8e1b2b', 'silk-deep' => '#3f0710', 'sheen' => '#d0505c',
                'kath' => '#3d0b47', 'kath-deep' => '#1e0424',
                'zari' => '#e4b951', 'zari-light' => '#fdebb0', 'zari-deep' => '#93701f',
                'cream' => '#fff5e6', 'ink' => '#5a0f1c', 'text' => '#fff1dc',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'sitar-bhoopali'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'curtain', 'panel' => 'silk-deep', 'trim' => 'zari', 'ink' => 'cream'],
];
