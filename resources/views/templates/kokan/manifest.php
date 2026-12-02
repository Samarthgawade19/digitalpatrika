<?php

/*
 * कोकण (Coastal)
 * Konkan-coast wedding: sunny sky, setting sun over animated layered sea waves, swaying coconut
 * palm silhouettes, a small fishing boat and gulls; sand-toned page with wave section edges,
 * Konkan-window (shuttered) portraits, ferry-ticket कार्यक्रम cards, a Mangalore-tile-roof
 * venue "house", polaroid gallery and a deep-sea footer.
 */
return [
    // Baloo 2: names + headings; Kalam: hand-written accents; Mukta: body.
    // (Yatra One, Amita, Kurale, Martel, Eczar break Marathi conjuncts: never use them.)
    'fonts' => 'family=Baloo+2:wght@600;700;800&family=Kalam:wght@400;700&family=Mukta:wght@400;500;600',
    'css' => 'resources/css/templates/kokan.css',

    'palettes' => [
        'samudra' => [
            'label' => 'Sea teal, sand & coral', 'label_mr' => 'समुद्र',
            'colors' => [
                'primary' => '#0f7a74', 'deep' => '#0b3b48', 'coral' => '#e9714f', 'sun' => '#f7b548',
                'sand' => '#f8eedd', 'foam' => '#e2f3ef', 'sky' => '#bfe6e4', 'horizon' => '#fde6c6',
                'sea' => '#137f86', 'sea2' => '#5cc0bb', 'palm' => '#173f3a', 'roof' => '#b5532f',
                'text' => '#24383c', 'muted' => '#5b7173',
            ],
        ],
        'suryasta' => [
            'label' => 'Sunset & navy', 'label_mr' => 'सूर्यास्त',
            'colors' => [
                'primary' => '#d9573a', 'deep' => '#1c2645', 'coral' => '#ea6f86', 'sun' => '#ffb347',
                'sand' => '#fff1e6', 'foam' => '#fde3d7', 'sky' => '#f6b3a2', 'horizon' => '#ffdcae',
                'sea' => '#2d4a7c', 'sea2' => '#6f86b8', 'palm' => '#22213d', 'roof' => '#b8452e',
                'text' => '#2a2538', 'muted' => '#6e6077',
            ],
        ],
        'hirwa' => [
            'label' => 'Palm green & cream', 'label_mr' => 'हिरवा',
            'colors' => [
                'primary' => '#2f7044', 'deep' => '#173a26', 'coral' => '#d9822b', 'sun' => '#f2c14e',
                'sand' => '#fbf6e7', 'foam' => '#e5f0dc', 'sky' => '#d3ecdc', 'horizon' => '#fbf1d2',
                'sea' => '#2e8a76', 'sea2' => '#7cc3a6', 'palm' => '#1d4128', 'roof' => '#b0562f',
                'text' => '#28331f', 'muted' => '#5f6b56',
            ],
        ],
    ],

    // Public template demo: background music from public/demo/music.
    'demo' => ['music' => 'santoor-utsav'],

    // Opening cover: style + palette colour names (see InvitationRenderer::opener).
    'opener' => ['style' => 'envelope', 'panel' => 'deep', 'trim' => 'sun', 'ink' => 'foam'],
];
