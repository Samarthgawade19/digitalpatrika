<?php

/*
 * राजेशाही (Premium royal)
 * Dark jewel-tone canvas, gold palace-arch frame, gold gradient names,
 * framed panels with ornamental dividers, diamond countdown, arch event cards.
 * Fonts (conjunct-safe): Rozha One (names), Gotu (headings), Tiro Devanagari Marathi (body).
 */
return [
    'fonts' => 'family=Rozha+One&family=Gotu&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;600',
    'css' => 'resources/css/templates/rajeshahi.css',

    'palettes' => [
        'jambhala' => [
            'label' => 'Royal purple', 'label_mr' => 'राजेशाही जांभळा',
            'colors' => ['primary' => '#3b1f4f', 'accent' => '#d9b45a', 'accent-light' => '#f5df9e', 'bg' => '#1d1027', 'panel' => '#2a1638', 'text' => '#f3e9d6'],
        ],
        'nila' => [
            'label' => 'Midnight blue', 'label_mr' => 'गडद निळा',
            'colors' => ['primary' => '#14284b', 'accent' => '#d4af61', 'accent-light' => '#f3dda0', 'bg' => '#0b1630', 'panel' => '#13233f', 'text' => '#ece6d6'],
        ],
        'pachu' => [
            'label' => 'Emerald', 'label_mr' => 'पाचू हिरवा',
            'colors' => ['primary' => '#0f3d33', 'accent' => '#d8b25c', 'accent-light' => '#f4df9f', 'bg' => '#08241e', 'panel' => '#0f332b', 'text' => '#ede7d4'],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'sitar-bhoopali'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'doors', 'panel' => 'bg', 'trim' => 'accent', 'ink' => 'accent-light'],
];
