{{-- Reusable lotus art (referenced with <use href="#km-...">). Colours come from CSS classes. --}}
<svg class="km-sprite" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="km-g-petal" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" class="km-s-petal"/><stop offset=".6" class="km-s-petal2"/><stop offset="1" class="km-s-white"/>
        </linearGradient>
        <linearGradient id="km-g-petal-front" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" class="km-s-petal-deep"/><stop offset=".5" class="km-s-petal"/><stop offset="1" class="km-s-petal2"/>
        </linearGradient>
        <radialGradient id="km-g-pad" cx=".45" cy=".4" r=".7">
            <stop offset="0" class="km-s-leaf"/><stop offset="1" class="km-s-leaf-dark"/>
        </radialGradient>
    </defs>

    {{-- Side-view lotus, base at the bottom centre --}}
    <symbol id="km-lotus" viewBox="0 0 120 84">
        <g transform="translate(60 76)">
            <g class="km-petal-back">
                <path d="M0 0C-11-17-10-40 0-58C10-40 11-17 0 0Z" transform="rotate(-66) scale(.8)"/>
                <path d="M0 0C-11-17-10-40 0-58C10-40 11-17 0 0Z" transform="rotate(66) scale(.8)"/>
                <path d="M0 0C-11-17-10-40 0-58C10-40 11-17 0 0Z" transform="rotate(-40) scale(.95)"/>
                <path d="M0 0C-11-17-10-40 0-58C10-40 11-17 0 0Z" transform="rotate(40) scale(.95)"/>
                <path d="M0 0C-11-17-10-40 0-58C10-40 11-17 0 0Z" transform="rotate(-16) scale(1.08)"/>
                <path d="M0 0C-11-17-10-40 0-58C10-40 11-17 0 0Z" transform="rotate(16) scale(1.08)"/>
                <path d="M0 0C-11-17-10-40 0-58C10-40 11-17 0 0Z" transform="scale(1.12)"/>
            </g>
            <g class="km-petal-front">
                <path d="M0 0C-17-13-16-33 0-46C16-33 17-13 0 0Z" transform="rotate(-52) scale(.82)"/>
                <path d="M0 0C-17-13-16-33 0-46C16-33 17-13 0 0Z" transform="rotate(52) scale(.82)"/>
                <path d="M0 0C-17-13-16-33 0-46C16-33 17-13 0 0Z" transform="rotate(-26) scale(.92)"/>
                <path d="M0 0C-17-13-16-33 0-46C16-33 17-13 0 0Z" transform="rotate(26) scale(.92)"/>
                <path d="M0 0C-17-13-16-33 0-46C16-33 17-13 0 0Z" transform="scale(.92)"/>
            </g>
            <path class="km-vein" d="M0-5V-36M-12-6-22-28M12-6 22-28"/>
        </g>
    </symbol>

    {{-- Lotus bud on a stem --}}
    <symbol id="km-bud" viewBox="0 0 30 70">
        <path class="km-stem" d="M15 70C15 56 13 44 15 30"/>
        <path class="km-bud-back" d="M15 32C5 24 6 10 15 0C24 10 25 24 15 32Z"/>
        <path class="km-bud-front" d="M15 32C9 26 9 14 13 6C20 13 21 26 15 32Z"/>
    </symbol>

    {{-- Lotus pad (perspective ellipse with a notch) --}}
    <symbol id="km-pad" viewBox="-46 -15 92 30">
        <path class="km-pad" d="M0 0L43-2.7A44 13 0 1 0 43 2.7Z"/>
        <path class="km-pad-vein" d="M0 0-40-5M0 0-42 4M0 0-20 12M0 0 12 12M0 0-18-12M0 0 14-12M0 0 34-8M0 0 34 8"/>
    </symbol>

    {{-- Ring of petals for round portraits / medallions (centre 100,100) --}}
    <symbol id="km-ring" viewBox="0 0 200 200">
        <g class="km-ring-back">
            @for ($i = 0; $i < 16; $i++)
                <path d="M100 30C88 21 90 8 100 0C110 8 112 21 100 30Z" transform="rotate({{ $i * 22.5 + 11.25 }} 100 100)"/>
            @endfor
        </g>
        <g class="km-ring-front">
            @for ($i = 0; $i < 16; $i++)
                <path d="M100 30C92 23 93 13 100 6C107 13 108 23 100 30Z" transform="rotate({{ $i * 22.5 }} 100 100)"/>
            @endfor
        </g>
        <circle class="km-ring-line" cx="100" cy="100" r="72"/>
        <circle class="km-ring-line km-ring-line-thin" cx="100" cy="100" r="67"/>
    </symbol>
</svg>
