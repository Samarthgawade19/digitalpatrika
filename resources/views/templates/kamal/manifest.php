<?php

/*
 * कमळ (Lotus pond)
 * Soft watercolour pastels: a calm lotus pond hero with ripples and drifting petals,
 * lotus-petal portrait rings, a lotus-flower muhurat medallion, water-bubble countdown,
 * pebble-shaped gallery and rounded cards with delicate gold hairlines.
 * Fonts (conjunct-safe): Laila (names), Tiro Devanagari Marathi (headings), Baloo 2 (body).
 */
return [
    'fonts' => 'family=Laila:wght@500;600&family=Tiro+Devanagari+Marathi&family=Baloo+2:wght@400;500;600',
    'css' => 'resources/css/templates/kamal.css',

    'palettes' => [
        'gulabi_kamal' => [
            'label' => 'Blush lotus', 'label_mr' => 'गुलाबी कमळ',
            'colors' => [
                'primary' => '#a8456a', 'accent' => '#c29a52', 'petal' => '#ee9bb6', 'petal2' => '#fde3ea',
                'leaf' => '#9fd4bd', 'leaf-dark' => '#4e957a', 'water' => '#dcf1ea', 'bg' => '#fffaf6', 'text' => '#4d3a43',
            ],
        ],
        'neel_kamal' => [
            'label' => 'Blue lotus', 'label_mr' => 'नील कमळ',
            'colors' => [
                'primary' => '#3f5c9c', 'accent' => '#b89656', 'petal' => '#a9bdf0', 'petal2' => '#e7edfc',
                'leaf' => '#a3d3c8', 'leaf-dark' => '#4a8a80', 'water' => '#e0eef8', 'bg' => '#f8fbff', 'text' => '#2f3a52',
            ],
        ],
        'suvarna_kamal' => [
            'label' => 'Peach & gold lotus', 'label_mr' => 'सुवर्ण कमळ',
            'colors' => [
                'primary' => '#a8573a', 'accent' => '#c08a2e', 'petal' => '#f5b293', 'petal2' => '#fde8da',
                'leaf' => '#b5d3a2', 'leaf-dark' => '#68905a', 'water' => '#fbf0e0', 'bg' => '#fffaf2', 'text' => '#4a3828',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'basuri-yaman'],
];
