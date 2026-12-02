<?php

/*
 * रांगोळी (Rangoli / Festive): vibrant, joyful, modern-festive.
 * A layered rangoli mandala blooms and slowly turns around the couple's photo (or monogram),
 * multicolour gradient names, dotted rangoli borders between sections, colourful side-strip
 * event cards, playful tilted gallery, half-mandala footer.
 * Fonts (conjunct-safe): Baloo 2 (names, headings), Kalam (accents), Mukta (body).
 */
return [
    'fonts' => 'family=Baloo+2:wght@600;700;800&family=Kalam:wght@400;700&family=Mukta:wght@400;600',
    'css' => 'resources/css/templates/rangoli.css',

    'palettes' => [
        'utsav' => [
            'label' => 'Festival', 'label_mr' => 'उत्सव',
            'colors' => [
                'bg' => '#fffaf3', 'surface' => '#ffffff', 'text' => '#2b1d3a', 'muted' => '#6b5b7a',
                'primary' => '#e6007e', 'c1' => '#e6007e', 'c2' => '#00a6a6', 'c3' => '#ff7a00', 'c4' => '#ffc400', 'c5' => '#7b2cbf',
                'ink' => '#5a189a', 'deep' => '#2b1055',
            ],
        ],
        'raat' => [
            'label' => 'Festive night', 'label_mr' => 'रात्र',
            'colors' => [
                'bg' => '#16103d', 'surface' => '#221a55', 'text' => '#f6f0ff', 'muted' => '#c9bfea',
                'primary' => '#ff3ea5', 'c1' => '#ff3ea5', 'c2' => '#22d3c5', 'c3' => '#ff9f1c', 'c4' => '#ffd60a', 'c5' => '#a66cff',
                'ink' => '#ffd60a', 'deep' => '#0b0826',
            ],
        ],
        'pastel' => [
            'label' => 'Pastel', 'label_mr' => 'पेस्टल',
            'colors' => [
                'bg' => '#fff7fb', 'surface' => '#ffffff', 'text' => '#3a2e45', 'muted' => '#7d6f8a',
                'primary' => '#d9539b', 'c1' => '#f07ab7', 'c2' => '#5cc9c0', 'c3' => '#ffab6e', 'c4' => '#ffd76e', 'c5' => '#a991e6',
                'ink' => '#b8427f', 'deep' => '#3d2c5c',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'santoor-utsav'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'envelope', 'panel' => 'deep', 'trim' => 'c2', 'ink' => 'surface'],
];
