<?php

/*
 * पेशवाई (Maratha / Peshwa heritage)
 * The hero is the Dilli Darwaza of Shaniwarwada: a stone gateway between two bastions (buruj) with
 * kangura battlements and fluttering bhagwa jaripatka flags, a teak arch frame with brass studs and the
 * great spiked doors standing open; the couple's photo is seen through the arch.
 * The page is carved teak (wood grain), sections are crowned by a fort parapet, events are teak door panels
 * with brass bosses, the countdown is a row of brass door studs, the muhurat and message are Peshwa-daftar
 * parchment letters with a ॥ श्री ॥ seal, a Puneri pagadi crowns the groom and a nath the bride.
 * Palette keys: page / page-deep / page-light = the carved wood background, wood / wood-deep = doors and panels,
 * bhagwa / bhagwa-deep = saffron flags and accents, brass / brass-light / brass-deep = brass, shela = the
 * shela (stole) cloth, stone / stone-deep = fort stone, parchment + ink = letters, text = light text.
 * Fonts (conjunct-safe): Laila (names, headings, dates), Tiro Devanagari Marathi (shloka, letters), Mukta (body).
 */
return [
    'fonts' => 'family=Laila:wght@500;600;700&family=Tiro+Devanagari+Marathi&family=Mukta:wght@400;500;600',
    'css' => 'resources/css/templates/peshwai.css',

    'palettes' => [
        'bhagwa' => [
            'label' => 'Saffron, teak & brass', 'label_mr' => 'भगवा',
            'colors' => [
                'primary' => '#e8711a', 'accent' => '#dcaa48',
                'page' => '#4a2610', 'page-deep' => '#1e0e05', 'page-light' => '#7c4520',
                'wood' => '#6e3c18', 'wood-deep' => '#2e1607',
                'bhagwa' => '#ec7417', 'bhagwa-deep' => '#a3420a',
                'brass' => '#dcaa48', 'brass-light' => '#f8e2a4', 'brass-deep' => '#8a6420',
                'shela' => '#1d6440', 'stone' => '#a08a70', 'stone-deep' => '#5e4c3c',
                'parchment' => '#fbf0d6', 'ink' => '#3e1f0c', 'text' => '#fbeed6',
            ],
        ],
        'hirwa-shela' => [
            'label' => 'Deep green & gold', 'label_mr' => 'हिरवा शेला',
            'colors' => [
                'primary' => '#0f4a31', 'accent' => '#e0b250',
                'page' => '#0f4a31', 'page-deep' => '#03200f', 'page-light' => '#22754f',
                'wood' => '#6a3a17', 'wood-deep' => '#2c1506',
                'bhagwa' => '#ec7417', 'bhagwa-deep' => '#a3420a',
                'brass' => '#e0b250', 'brass-light' => '#fbe7ad', 'brass-deep' => '#8c6a22',
                'shela' => '#8e1b2c', 'stone' => '#a8957c', 'stone-deep' => '#5f5040',
                'parchment' => '#fbf3dc', 'ink' => '#0b3322', 'text' => '#f4efda',
            ],
        ],
        'kesari-jambhla' => [
            'label' => 'Saffron & purple', 'label_mr' => 'केशरी-जांभळा',
            'colors' => [
                'primary' => '#43175a', 'accent' => '#f0a73a',
                'page' => '#43175a', 'page-deep' => '#1a0626', 'page-light' => '#6f3290',
                'wood' => '#6a3816', 'wood-deep' => '#2c1406',
                'bhagwa' => '#f27a12', 'bhagwa-deep' => '#ad4708',
                'brass' => '#e8b24a', 'brass-light' => '#fde4a6', 'brass-deep' => '#8f641c',
                'shela' => '#a84c0a', 'stone' => '#a68e78', 'stone-deep' => '#5c4a40',
                'parchment' => '#fdf1dc', 'ink' => '#3a1250', 'text' => '#fbeedd',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'sitar-bhoopali'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'doors', 'panel' => 'wood', 'trim' => 'brass', 'ink' => 'parchment'],
];
