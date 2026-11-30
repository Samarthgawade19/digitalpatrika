<?php

/*
 * फुलोरा (Botanical / floral stationery)
 * Ivory editorial canvas with large layered flower bunches (peonies, roses, leaves,
 * eucalyptus) in the corners, framed photos with floral corners, stationery cards,
 * airy whitespace. Feels like a printed floral wedding suite.
 * Fonts (conjunct-safe): Rozha One (names), Laila (headings), Mukta (body).
 */
return [
    'fonts' => 'family=Rozha+One&family=Laila:wght@400;600;700&family=Mukta:wght@300;400;600',
    'css' => 'resources/css/templates/phulora.css',

    'palettes' => [
        'gulab' => [
            'label' => 'Rose & green', 'label_mr' => 'गुलाब',
            'colors' => [
                'primary' => '#7c2d40', 'accent' => '#b08d57', 'flower' => '#e88d9e', 'flower-light' => '#fadadf', 'flower-deep' => '#b24760',
                'leaf' => '#94b38f', 'leaf-deep' => '#3e6a4b', 'bg' => '#faf6f0', 'paper' => '#fffdfa', 'text' => '#3d3434', 'line' => '#e7dccf',
            ],
        ],
        'mogra' => [
            'label' => 'Jasmine & sage', 'label_mr' => 'मोगरा',
            'colors' => [
                'primary' => '#46604d', 'accent' => '#ad9461', 'flower' => '#f3efe4', 'flower-light' => '#ffffff', 'flower-deep' => '#c9bea6',
                'leaf' => '#a8bea1', 'leaf-deep' => '#56775c', 'bg' => '#f5f4ee', 'paper' => '#fffffc', 'text' => '#323a33', 'line' => '#dde2d6',
            ],
        ],
        'jaswand' => [
            'label' => 'Hibiscus red', 'label_mr' => 'जास्वंद',
            'colors' => [
                'primary' => '#8c1529', 'accent' => '#b6873a', 'flower' => '#d9303f', 'flower-light' => '#f58a8a', 'flower-deep' => '#8c1529',
                'leaf' => '#4c8a5a', 'leaf-deep' => '#1f4d2e', 'bg' => '#fbf6ef', 'paper' => '#fffcf8', 'text' => '#3a2a26', 'line' => '#ecdccb',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'basuri-yaman'],
];
