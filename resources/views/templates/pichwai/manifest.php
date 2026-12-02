<?php

/*
 * पिछवाई (Nathdwara Pichwai painting)
 * The page is a painted cloth hanging: a night-indigo (or teal) ground with tiny painted flowers,
 * a brocade-bordered hero panel with jasmine garlands, kadamba trees, a cusped window (photo or
 * peacock-feather fan + lotus monogram), Kamadhenu cows at a lotus pond, and lotus/feather motifs throughout.
 * Palette keys: ground / ground-deep / ground-light = painted cloth, lotus* = lotus pinks,
 * leaf* = pond greens, gold* = fine gold outlines, brocade* = the border cloth, peacock* = feather eye,
 * cow / cream = white paint, ink = dark text on the cream muhurat panel.
 * Fonts (conjunct-safe): Tiro Devanagari Marathi (names, headings), Laila (dates, body).
 */
return [
    'fonts' => 'family=Tiro+Devanagari+Marathi&family=Laila:wght@400;500;600',
    'css' => 'resources/css/templates/pichwai.css',

    'palettes' => [
        'shyam' => [
            'label' => 'Indigo & lotus pink', 'label_mr' => 'श्याम',
            'colors' => [
                'primary' => '#16224f', 'accent' => '#dcb059',
                'ground' => '#16224f', 'ground-deep' => '#0a1131', 'ground-light' => '#2a3c80',
                'lotus' => '#ea7fa0', 'lotus-deep' => '#b23a66', 'lotus-light' => '#ffe0e8',
                'leaf' => '#2e7a4f', 'leaf-deep' => '#123f2a', 'leaf-light' => '#6fb27d',
                'gold' => '#dcb059', 'gold-light' => '#f8e2a0', 'gold-deep' => '#94702a',
                'blossom' => '#d9762b', 'brocade' => '#8e1a33', 'brocade-deep' => '#4c0a1b',
                'peacock' => '#1d8a7e', 'peacock-blue' => '#1d3f9a', 'bronze' => '#b4822c',
                'cow' => '#fbf6ea', 'cream' => '#fff7e6', 'ink' => '#1b2350', 'text' => '#f6eedb',
            ],
        ],
        'hirva' => [
            'label' => 'Deep teal & pink', 'label_mr' => 'हिरवा',
            'colors' => [
                'primary' => '#0c4a47', 'accent' => '#e2b85a',
                'ground' => '#0c4a47', 'ground-deep' => '#042624', 'ground-light' => '#16706a',
                'lotus' => '#f08aa8', 'lotus-deep' => '#bd3d6c', 'lotus-light' => '#ffe3ea',
                'leaf' => '#3d8a3e', 'leaf-deep' => '#1b4a22', 'leaf-light' => '#8cc47a',
                'gold' => '#e2b85a', 'gold-light' => '#fae6a8', 'gold-deep' => '#977229',
                'blossom' => '#e07a2a', 'brocade' => '#7a1446', 'brocade-deep' => '#3f0824',
                'peacock' => '#2a9d8c', 'peacock-blue' => '#20469e', 'bronze' => '#b98a32',
                'cow' => '#fdf8ec', 'cream' => '#fff8e8', 'ink' => '#0b3a38', 'text' => '#f4efdc',
            ],
        ],
        'sharad' => [
            'label' => 'Moonlit white lotus', 'label_mr' => 'शरद पौर्णिमा',
            'colors' => [
                'primary' => '#1a2254', 'accent' => '#d9c58e',
                'ground' => '#1a2254', 'ground-deep' => '#0b0f2e', 'ground-light' => '#323f86',
                'lotus' => '#f3ece0', 'lotus-deep' => '#c6b9a6', 'lotus-light' => '#ffffff',
                'leaf' => '#2f6f5a', 'leaf-deep' => '#123a30', 'leaf-light' => '#79ad95',
                'gold' => '#d9c58e', 'gold-light' => '#f7efd0', 'gold-deep' => '#8d7b46',
                'blossom' => '#e2a54a', 'brocade' => '#2a3474', 'brocade-deep' => '#141a45',
                'peacock' => '#2a8e8a', 'peacock-blue' => '#2c4fa8', 'bronze' => '#b8975a',
                'cow' => '#fbf8f0', 'cream' => '#fbf7ee', 'ink' => '#1a2254', 'text' => '#f3efe4',
            ],
        ],
    ],

    'demo' => ['music' => 'basuri-yaman'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'curtain', 'panel' => 'ground-deep', 'trim' => 'gold', 'ink' => 'cream'],
];
