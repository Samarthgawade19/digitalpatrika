{{-- Botanical art (peony, rose, leaves, eucalyptus, fillers, corner bunch). Colours come from CSS classes. --}}
<svg class="pf-sprite" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="pf-g-leaf" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" class="pf-s-leaf"/><stop offset="1" class="pf-s-leaf-deep"/>
        </linearGradient>
        <linearGradient id="pf-g-leaf2" x1="0" y1="1" x2="1" y2="0">
            <stop offset="0" class="pf-s-leaf-deep"/><stop offset="1" class="pf-s-leaf"/>
        </linearGradient>
        <linearGradient id="pf-g-mid" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" class="pf-s-flower-light"/><stop offset="1" class="pf-s-flower"/>
        </linearGradient>
        <linearGradient id="pf-g-inner" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" class="pf-s-flower"/><stop offset="1" class="pf-s-flower-deep"/>
        </linearGradient>
        <radialGradient id="pf-g-rose" cx=".45" cy=".4" r=".65">
            <stop offset="0" class="pf-s-flower-light"/><stop offset=".55" class="pf-s-flower"/><stop offset="1" class="pf-s-flower-deep"/>
        </radialGradient>
    </defs>

    {{-- Leaf pointing right, base at the left middle --}}
    <symbol id="pf-leaf" viewBox="0 0 100 40">
        <path class="pf-leaf" d="M2 20C24 3 64 1 98 20C64 39 24 37 2 20Z"/>
        <path class="pf-rib" d="M4 20C40 18 70 18 96 20M30 19 42 10M50 19 62 9M30 21 42 30M50 21 62 31M70 20 78 13M70 20 78 27"/>
    </symbol>
    <symbol id="pf-leaf-b" viewBox="0 0 100 40">
        <path class="pf-leaf-b" d="M2 20C20 6 60 2 98 20C60 38 20 34 2 20Z"/>
        <path class="pf-rib" d="M4 20C40 19 70 19 96 20"/>
    </symbol>

    {{-- Eucalyptus sprig, stem from left to right --}}
    <symbol id="pf-euc" viewBox="0 0 160 60">
        <path class="pf-stem" d="M0 32C40 30 90 26 158 30"/>
        <g class="pf-euc-leaf">
            <ellipse cx="22" cy="20" rx="10" ry="8"/><ellipse cx="30" cy="44" rx="10" ry="8"/>
            <ellipse cx="52" cy="17" rx="11" ry="9"/><ellipse cx="62" cy="42" rx="11" ry="9"/>
            <ellipse cx="86" cy="15" rx="10" ry="8"/><ellipse cx="96" cy="40" rx="10" ry="8"/>
            <ellipse cx="118" cy="16" rx="9" ry="7"/><ellipse cx="126" cy="38" rx="8" ry="7"/>
            <ellipse cx="148" cy="24" rx="7" ry="6"/>
        </g>
    </symbol>

    {{-- Peony (top view) --}}
    <symbol id="pf-peony" viewBox="-50 -50 100 100">
        <g class="pf-pe-outer">
            @for ($i = 0; $i < 8; $i++)
                <path d="M0-4C-20-12-30-40-10-47L0-43 10-47C30-40 20-12 0-4Z" transform="rotate({{ $i * 45 }})"/>
            @endfor
        </g>
        <g class="pf-pe-mid">
            @for ($i = 0; $i < 7; $i++)
                <path d="M0-4C-20-12-30-40-10-47L0-43 10-47C30-40 20-12 0-4Z" transform="rotate({{ $i * 51.4 + 22 }}) scale(.7)"/>
            @endfor
        </g>
        <g class="pf-pe-inner">
            @for ($i = 0; $i < 6; $i++)
                <path d="M0-4C-20-12-30-40-10-47L0-43 10-47C30-40 20-12 0-4Z" transform="rotate({{ $i * 60 + 10 }}) scale(.42)"/>
            @endfor
        </g>
        <circle class="pf-pe-heart" r="6"/>
        <g class="pf-stamen">
            <circle cx="0" cy="-9" r="1.6"/><circle cx="8" cy="-4" r="1.6"/><circle cx="7" cy="6" r="1.6"/>
            <circle cx="-3" cy="9" r="1.6"/><circle cx="-9" cy="2" r="1.6"/><circle cx="-6" cy="-7" r="1.6"/>
        </g>
    </symbol>

    {{-- Rose (top view) --}}
    <symbol id="pf-rose" viewBox="-40 -40 80 80">
        <circle class="pf-ro-base" r="35"/>
        <path class="pf-ro-petal" d="M-31 8C-33-20-8-35 16-28-4-24-20-12-21 12Z"/>
        <path class="pf-ro-petal" d="M31-6C33 22 8 35-16 28 4 24 20 12 21-12Z"/>
        <path class="pf-ro-petal pf-ro-petal-2" d="M-18-20C2-30 24-16 22 4 16-10 2-18-18-20Z"/>
        <path class="pf-ro-petal pf-ro-petal-2" d="M18 20C-2 30-24 16-22-4-16 10-2 18 18 20Z"/>
        <circle class="pf-ro-cup" r="12"/>
        <path class="pf-ro-swirl" d="M2-4C8-4 8 4 2 6-6 8-10 0-6-6-2-14 12-12 14-2 16 10 4 18-6 16"/>
    </symbol>

    {{-- Rose bud --}}
    <symbol id="pf-bud" viewBox="0 0 40 60">
        <path class="pf-stem" d="M20 60C20 48 19 40 20 30"/>
        <path class="pf-leaf-b" d="M20 44C10 40 6 34 4 30 12 30 18 36 20 44Z"/>
        <path class="pf-bud" d="M20 32C9 28 8 14 20 4 32 14 31 28 20 32Z"/>
        <path class="pf-bud-wrap" d="M20 32C12 28 12 20 15 14 20 20 22 26 20 32ZM20 32C28 28 28 20 25 14 20 20 18 26 20 32Z"/>
    </symbol>

    {{-- Little five-petal filler blossom --}}
    <symbol id="pf-filler" viewBox="-12 -12 24 24">
        <g class="pf-fl">
            @for ($i = 0; $i < 5; $i++)
                <ellipse cx="0" cy="-6" rx="3.6" ry="5" transform="rotate({{ $i * 72 }})"/>
            @endfor
        </g>
        <circle class="pf-fl-heart" r="2.2"/>
    </symbol>

    {{-- Corner bunch: flowers clustered around the top-left corner (0,0), greenery radiating out --}}
    <symbol id="pf-bunch" viewBox="0 0 300 300">
        <use href="#pf-euc" x="10" y="2" width="250" height="94" transform="rotate(4 10 49)"/>
        <use href="#pf-euc" x="6" y="40" width="240" height="90" transform="rotate(76 6 85)"/>
        <use href="#pf-leaf" x="70" y="40" width="160" height="64" transform="rotate(16 70 72)"/>
        <use href="#pf-leaf-b" x="70" y="70" width="130" height="52" transform="rotate(42 70 96)"/>
        <use href="#pf-leaf" x="50" y="80" width="150" height="60" transform="rotate(66 50 110)"/>
        <use href="#pf-leaf-b" x="110" y="10" width="110" height="44" transform="rotate(-8 110 32)"/>
        <use href="#pf-leaf-b" x="20" y="120" width="110" height="44" transform="rotate(98 20 142)"/>
        <use href="#pf-bud" x="196" y="60" width="38" height="57" transform="rotate(70 215 88)"/>
        <use href="#pf-bud" x="66" y="190" width="34" height="51" transform="rotate(-160 83 215)"/>
        <use href="#pf-rose" x="118" y="8" width="84" height="84"/>
        <use href="#pf-rose" x="6" y="118" width="78" height="78"/>
        <use href="#pf-rose" x="118" y="104" width="54" height="54"/>
        <use href="#pf-peony" x="-14" y="-14" width="150" height="150"/>
        <use href="#pf-filler" x="196" y="22" width="22" height="22"/>
        <use href="#pf-filler" x="214" y="44" width="16" height="16"/>
        <use href="#pf-filler" x="172" y="150" width="20" height="20"/>
        <use href="#pf-filler" x="96" y="176" width="18" height="18"/>
        <use href="#pf-filler" x="30" y="208" width="20" height="20"/>
        <use href="#pf-filler" x="150" y="94" width="14" height="14"/>
    </symbol>

    {{-- Horizontal sprig divider: a rose with leaves on both sides --}}
    <symbol id="pf-sprig" viewBox="0 0 240 48">
        <use href="#pf-leaf-b" x="104" y="12" width="84" height="32" transform="rotate(172 104 28)"/>
        <use href="#pf-leaf" x="104" y="10" width="66" height="26" transform="rotate(205 104 23)"/>
        <use href="#pf-leaf-b" x="136" y="12" width="84" height="32" transform="rotate(8 136 28)"/>
        <use href="#pf-leaf" x="136" y="10" width="66" height="26" transform="rotate(-25 136 23)"/>
        <use href="#pf-filler" x="70" y="26" width="14" height="14"/>
        <use href="#pf-filler" x="156" y="26" width="14" height="14"/>
        <use href="#pf-rose" x="100" y="4" width="40" height="40"/>
    </symbol>
    {{-- Round leaf wreath (centre 100,100) for the monogram --}}
    <symbol id="pf-wreath" viewBox="0 0 200 200">
        <circle class="pf-wreath-line" cx="100" cy="100" r="78"/>
        @for ($i = 0; $i < 22; $i++)
            @if ($i % 11 !== 0)
                <use href="#pf-leaf-b" x="100" y="16" width="34" height="14" transform="rotate({{ $i * 16.36 }} 100 100) rotate({{ $i < 11 ? 150 : 30 }} 100 23)"/>
            @endif
        @endfor
        <use href="#pf-rose" x="84" y="160" width="32" height="32"/>
        <use href="#pf-filler" x="68" y="168" width="14" height="14"/>
        <use href="#pf-filler" x="118" y="168" width="14" height="14"/>
    </symbol>
</svg>
