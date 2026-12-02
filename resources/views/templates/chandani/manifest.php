<?php

/*
 * चांदणी (Starlight)
 * Night-sky invitation: deep gradient sky with a fixed twinkling star field, a glowing full
 * moon in the hero (the hero photo/video is framed inside the moon), a shooting star,
 * silver + pale-gold script names, constellation dividers, glass panels and moon-orb countdown.
 */
return [
    // Kalam: romantic script names; Laila: headings; Mukta: body.
    // (Yatra One, Amita, Kurale, Martel, Eczar break Marathi conjuncts: never use them.)
    'fonts' => 'family=Kalam:wght@400;700&family=Laila:wght@500;600;700&family=Mukta:wght@400;500;600',
    'css' => 'resources/css/templates/chandani.css',

    'palettes' => [
        'nila' => [
            'label' => 'Midnight & silver', 'label_mr' => 'निळी रात्र',
            'colors' => [
                'primary' => '#0b1236', 'bg' => '#050a22', 'sky2' => '#101c4a', 'sky3' => '#27306e',
                'silver' => '#e4eaff', 'gold' => '#f3d98b', 'glow' => '#8fa8ff',
                'text' => '#dfe5fb', 'muted' => '#a3aed6',
            ],
        ],
        'jambhali' => [
            'label' => 'Violet night & gold', 'label_mr' => 'जांभळी रात्र',
            'colors' => [
                'primary' => '#1c0b33', 'bg' => '#10051f', 'sky2' => '#2a0f4a', 'sky3' => '#4d1f72',
                'silver' => '#f3e8ff', 'gold' => '#f5c96a', 'glow' => '#c39bff',
                'text' => '#efe4fb', 'muted' => '#bba6d6',
            ],
        ],
        'pahat' => [
            'label' => 'Dawn: teal to rose', 'label_mr' => 'पहाट',
            'colors' => [
                'primary' => '#08303a', 'bg' => '#05232c', 'sky2' => '#0f4a58', 'sky3' => '#8a4a68',
                'silver' => '#fff0ea', 'gold' => '#ffd49a', 'glow' => '#ffad9e',
                'text' => '#fbeee9', 'muted' => '#d4b6b4',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'basuri-yaman'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'envelope', 'panel' => 'bg', 'trim' => 'gold', 'ink' => 'text'],
];
