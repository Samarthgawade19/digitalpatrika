{{-- Shared SVG paint servers: faceted mirror pattern (थिकरी), mirror sheen, coloured glass and lantern glow. Colours come from the palette via CSS. --}}
<svg class="shm-defs" width="0" height="0" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="shm-mirror" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" class="shm-st-dark"/>
            <stop offset=".3" class="shm-st-light"/>
            <stop offset=".45" class="shm-st-mirror"/>
            <stop offset=".6" class="shm-st-white"/>
            <stop offset=".78" class="shm-st-dark"/>
            <stop offset="1" class="shm-st-mirror"/>
        </linearGradient>
        <linearGradient id="shm-glass" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" class="shm-st-glass-light"/>
            <stop offset=".55" class="shm-st-glass"/>
            <stop offset="1" class="shm-st-wall-deep"/>
        </linearGradient>
        <radialGradient id="shm-glow">
            <stop offset="0" class="shm-st-glow"/>
            <stop offset="1" class="shm-st-glow-0"/>
        </radialGradient>
        <pattern id="shm-facets" width="13" height="13" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <path class="shm-fa-gap" d="M0 0h13v13H0z"/>
            <path class="shm-fa-1" d="M.6 .4h11.8L6.5 6.1z"/>
            <path class="shm-fa-2" d="M12.6 .6v11.8L6.9 6.5z"/>
            <path class="shm-fa-3" d="M12.4 12.6H.6l5.9-5.7z"/>
            <path class="shm-fa-4" d="M.4 12.4V.6l5.7 5.9z"/>
        </pattern>
        <pattern id="shm-facets-glass" width="11" height="11" patternUnits="userSpaceOnUse">
            <path class="shm-fa-gap" d="M0 0h11v11H0z"/>
            <path class="shm-fa-1" d="M.5 .3h10L5.5 5.1z"/>
            <path class="shm-fa-g" d="M10.7 .5v10L5.9 5.5z"/>
            <path class="shm-fa-3" d="M10.5 10.7H.5l5-4.8z"/>
            <path class="shm-fa-g2" d="M.3 10.5V.5l4.8 5z"/>
        </pattern>
    </defs>
</svg>
