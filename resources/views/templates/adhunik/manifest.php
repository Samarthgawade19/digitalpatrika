<?php

/*
 * आधुनिक (Modern elegant)
 * Ivory canvas, arch-framed photo / monogram, stacked script names,
 * airy cards, vertical event timeline, masonry gallery.
 * Fonts (conjunct-safe): Kalam (names), Laila (headings), Mukta (body).
 * (Sahitya was dropped: under lang="mr" its reph in मुहूर्त / कार्यक्रम renders as a floating bar.)
 */
return [
    'fonts' => 'family=Kalam:wght@400;700&family=Laila:wght@500;600&family=Mukta:wght@300;400;600',
    'css' => 'resources/css/templates/adhunik.css',

    'palettes' => [
        'gulabi' => [
            'label' => 'Blush', 'label_mr' => 'गुलाबी',
            'colors' => ['primary' => '#7a4b5a', 'accent' => '#c9a27e', 'soft' => '#f3e3e1', 'bg' => '#fbf7f4', 'text' => '#4a3b3f', 'line' => '#e6d3cc'],
        ],
        'pista' => [
            'label' => 'Sage', 'label_mr' => 'पिस्ता',
            'colors' => ['primary' => '#4f6b5a', 'accent' => '#b89b6a', 'soft' => '#e4ebe1', 'bg' => '#f7f8f3', 'text' => '#34403a', 'line' => '#d5dfd0'],
        ],
        'aakashi' => [
            'label' => 'Dusk blue', 'label_mr' => 'आकाशी',
            'colors' => ['primary' => '#3f5873', 'accent' => '#c4a36a', 'soft' => '#e2e8f0', 'bg' => '#f8f9fb', 'text' => '#2f3a47', 'line' => '#d3dbe6'],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'basuri-yaman'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'envelope', 'panel' => 'primary', 'trim' => 'accent', 'ink' => 'bg'],
];
