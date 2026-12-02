<?php

/*
 * सुवर्ण (Gold Deco, premium)
 * Art-deco: near-black / emerald / navy canvas, metallic gold-foil gradients,
 * sunburst rays, deco fans, stepped double-line frames, cut-corner portraits,
 * symmetrical layout and a slow gold sheen sweeping across names and headings.
 * Fonts (conjunct-safe): Rozha One (names), Laila (headings), Tiro Devanagari Marathi (verses), Mukta (body).
 */
return [
    'fonts' => 'family=Rozha+One&family=Laila:wght@500;600&family=Tiro+Devanagari+Marathi&family=Mukta:wght@300;400;600',
    'css' => 'resources/css/templates/suvarna.css',

    'palettes' => [
        'kala-sone' => [
            'label' => 'Black & gold', 'label_mr' => 'काळं-सोनं',
            'colors' => [
                'bg' => '#0b0b0d', 'panel' => '#141417', 'deep' => '#000000',
                'gold' => '#d4af37', 'gold-light' => '#f8e7a6', 'gold-dark' => '#8a6a1c',
                'text' => '#eee6d2', 'muted' => '#a79e88', 'primary' => '#0b0b0d',
            ],
        ],
        'pachu' => [
            'label' => 'Emerald & gold', 'label_mr' => 'पाचू हिरवा',
            'colors' => [
                'bg' => '#062a23', 'panel' => '#0a372e', 'deep' => '#021813',
                'gold' => '#d8b24a', 'gold-light' => '#fbeab0', 'gold-dark' => '#8c6b1f',
                'text' => '#ecf0e4', 'muted' => '#a5b8a8', 'primary' => '#062a23',
            ],
        ],
        'neelam' => [
            'label' => 'Navy & champagne', 'label_mr' => 'नीलम',
            'colors' => [
                'bg' => '#0a1431', 'panel' => '#111e44', 'deep' => '#050b1e',
                'gold' => '#d9c08f', 'gold-light' => '#fbf0d6', 'gold-dark' => '#8d7650',
                'text' => '#ece8de', 'muted' => '#a3a8bc', 'primary' => '#0a1431',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'sitar-bhoopali'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'doors', 'panel' => 'deep', 'trim' => 'gold', 'ink' => 'gold-light'],
];
