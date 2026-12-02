<?php

/*
 * गजराज (royal wedding procession)
 * A royal varat: two caparisoned elephants (painted faces, jhool cloth, ambari, bells, tassels and
 * chhatri umbrellas) face each other below an arched palace jharokha that holds the couple's photo.
 * A palace silhouette, a velvet shamiana valance, marigold torans and falling rose petals frame the hero;
 * the events are drawn as a procession route.
 * Palette keys: velvet / velvet-deep / velvet-light = the shamiana velvet (page background),
 * jhool / jhool-deep = the elephants' cloth and jewel accents, gold / gold-light / gold-deep = zari and brass,
 * gaja / gaja-deep = the elephants, cream + ink = the light parchment panels, petal = rose petals.
 * Fonts (conjunct-safe): Rozha One (names, headings; never digits), Laila (dates, sub-headings), Baloo 2 (body).
 */
return [
    'fonts' => 'family=Rozha+One&family=Laila:wght@500;600;700&family=Baloo+2:wght@400;500;600',
    'css' => 'resources/css/templates/gajraj.css',

    'palettes' => [
        'shahi-lal' => [
            'label' => 'Royal red & gold', 'label_mr' => 'शाही लाल',
            'colors' => [
                'primary' => '#8a1020', 'accent' => '#e3b04b',
                'velvet' => '#8a1020', 'velvet-deep' => '#3a050b', 'velvet-light' => '#c7303f',
                'jhool' => '#0f6b4f', 'jhool-deep' => '#063a2a',
                'gold' => '#e3b04b', 'gold-light' => '#fde7a0', 'gold-deep' => '#8f6a1c',
                'gaja' => '#9297a8', 'gaja-deep' => '#5f6477',
                'cream' => '#fff5e1', 'ink' => '#4a0b14', 'text' => '#fff1d6', 'petal' => '#ef5b73',
            ],
        ],
        'pachu' => [
            'label' => 'Emerald & gold', 'label_mr' => 'पाचू',
            'colors' => [
                'primary' => '#0d5c45', 'accent' => '#e6b852',
                'velvet' => '#0d5c45', 'velvet-deep' => '#03271c', 'velvet-light' => '#22906c',
                'jhool' => '#a3122f', 'jhool-deep' => '#5a0716',
                'gold' => '#e6b852', 'gold-light' => '#fdeaa8', 'gold-deep' => '#8d6b1e',
                'gaja' => '#979caa', 'gaja-deep' => '#636878',
                'cream' => '#fbf6e6', 'ink' => '#073426', 'text' => '#f5f0dc', 'petal' => '#f37b8e',
            ],
        ],
        'keshar' => [
            'label' => 'Saffron & maroon', 'label_mr' => 'केशर',
            'colors' => [
                'primary' => '#6e1226', 'accent' => '#f2a93b',
                'velvet' => '#6e1226', 'velvet-deep' => '#2e0510', 'velvet-light' => '#a8283f',
                'jhool' => '#c9600f', 'jhool-deep' => '#7a3005',
                'gold' => '#f2b544', 'gold-light' => '#ffe6a8', 'gold-deep' => '#94600f',
                'gaja' => '#959aab', 'gaja-deep' => '#606577',
                'cream' => '#fff3e0', 'ink' => '#5a0e1e', 'text' => '#fff0d8', 'petal' => '#ffa94d',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'shehnai-mangal'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'curtain', 'panel' => 'velvet', 'trim' => 'gold', 'ink' => 'cream'],
];
