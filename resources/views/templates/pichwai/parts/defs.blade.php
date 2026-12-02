{{--
    Shared Pichwai artwork, defined once per page and reused with <use href="#…">.
    Colours come from classes (pw-f-*, pw-s-*) so every palette repaints the art.
    lotus / bud / cow / feather / kadamba are symbols; pond + garland are tiling patterns.
--}}
@php
    // A pointed lotus petal of length $l and half-width $w, pointing up from (0,0).
    $petal = fn ($l, $w) => sprintf('M0 0C%1$s %2$s %3$s %4$s 0 %5$sC%6$s %4$s %7$s %2$s 0 0Z',
        -$w, -$l * .3, -$w * .72, -$l * .72, -$l, $w * .72, $w);
    $vein = fn ($l, $w) => sprintf('M0 -3V%1$sM0 -4C%2$s %3$s %4$s %5$s 0 %6$sM0 -4C%7$s %3$s %8$s %5$s 0 %6$s',
        -$l * .82, -$w * .5, -$l * .3, -$w * .45, -$l * .62, -$l * .9, $w * .5, $w * .45);
    // Kadamba canopy: overlapping lobes filled with a dense, deterministic scatter of leaves and round blossoms.
    $lobes = [[100, 62, 50], [56, 88, 44], [144, 88, 44], [74, 122, 40], [126, 122, 40], [100, 104, 46], [100, 30, 30]];
    $leaves = [];
    $blossoms = [];
    foreach ($lobes as $j => [$cx, $cy, $cr]) {
        for ($i = 0; $i < 30; $i++) {
            $a = $i * 2.39996 + $j;
            $r = $cr * sqrt(($i + .5) / 30);
            $leaves[] = [round($cx + cos($a) * $r, 1), round($cy + sin($a) * $r, 1), round(rad2deg($a) + 90 + ($i % 7) * 11), ($i + $j) % 3];
        }
        for ($i = 0; $i < 4; $i++) {
            $a = $i * 1.7 + $j * 2.1;
            $r = $cr * (.35 + .17 * $i);
            $blossoms[] = [round($cx + cos($a) * $r, 1), round($cy + sin($a) * $r, 1)];
        }
    }
@endphp
<svg class="pw-defs" width="0" height="0" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="pw-g-petal" x1="0" y1="1" x2="0" y2="0">
            <stop offset="0" class="pw-st-lotus-deep"/><stop offset=".55" class="pw-st-lotus"/><stop offset="1" class="pw-st-lotus-light"/>
        </linearGradient>
        <linearGradient id="pw-g-petal-back" x1="0" y1="1" x2="0" y2="0">
            <stop offset="0" class="pw-st-lotus-deep"/><stop offset="1" class="pw-st-lotus"/>
        </linearGradient>
        <radialGradient id="pw-g-blossom" cx=".4" cy=".35" r=".7">
            <stop offset="0" class="pw-st-gold-light"/><stop offset=".6" class="pw-st-gold"/><stop offset="1" class="pw-st-blossom"/>
        </radialGradient>
        <radialGradient id="pw-g-disc" cx=".4" cy=".3" r=".75">
            <stop offset="0" class="pw-st-gold-light"/><stop offset=".7" class="pw-st-gold"/><stop offset="1" class="pw-st-gold-deep"/>
        </radialGradient>
        <radialGradient id="pw-g-halo">
            <stop offset="0" class="pw-st-gold-light" stop-opacity=".55"/><stop offset=".45" class="pw-st-gold" stop-opacity=".18"/><stop offset="1" class="pw-st-gold" stop-opacity="0"/>
        </radialGradient>
        <radialGradient id="pw-g-leaf" cx=".5" cy=".5" r=".6">
            <stop offset="0" class="pw-st-leaf-light"/><stop offset="1" class="pw-st-leaf"/>
        </radialGradient>

        {{-- Lotus (side view, Nathdwara style): back, middle and front petals with fine veins and gold outline --}}
        <symbol id="pw-lotus" viewBox="0 0 120 100">
            <path class="pw-s-leaf" d="M60 82C60 88 59.5 94 59 100"/>
            <path class="pw-f-leaf" d="M60 82C47 86 33 83 24 73 38 71 51 74 60 82Z"/>
            <path class="pw-f-leaf" d="M60 82C73 86 87 83 96 73 82 71 69 74 60 82Z"/>
            <path class="pw-s-leaf-light" d="M58 82C48 81 38 78 30 74M62 82C72 81 82 78 90 74"/>
            @foreach ([[-70, 44, 10], [70, 44, 10], [-46, 54, 11], [46, 54, 11]] as [$a, $l, $w])
                <g transform="translate(60 80) rotate({{ $a }})"><path class="pw-petal-back" d="{{ $petal($l, $w) }}"/><path class="pw-vein" d="{{ $vein($l, $w) }}"/></g>
            @endforeach
            @foreach ([[-28, 62, 12], [28, 62, 12], [-12, 66, 12.5], [12, 66, 12.5], [0, 70, 13]] as [$a, $l, $w])
                <g transform="translate(60 80) rotate({{ $a }})"><path class="pw-petal" d="{{ $petal($l, $w) }}"/><path class="pw-vein" d="{{ $vein($l, $w) }}"/></g>
            @endforeach
            @foreach ([[-40, 40, 12], [40, 40, 12]] as [$a, $l, $w])
                <g transform="translate(60 82) rotate({{ $a }})"><path class="pw-petal" d="{{ $petal($l, $w) }}"/><path class="pw-vein" d="{{ $vein($l, $w) }}"/></g>
            @endforeach
        </symbol>

        {{-- Lotus bud on a stem --}}
        <symbol id="pw-bud" viewBox="0 0 30 80">
            <path class="pw-s-leaf" d="M15 40C15 55 14 68 15 80"/>
            <path class="pw-petal-back" d="M15 42C5 34 6 16 15 2 24 16 25 34 15 42Z"/>
            <path class="pw-petal" d="M15 42C9 34 9 18 15 6 21 18 21 34 15 42Z"/>
            <path class="pw-vein" d="M15 40V12"/>
            <path class="pw-f-leaf" d="M15 44C10 44 6 41 5 36 10 37 13 40 15 44ZM15 44C20 44 24 41 25 36 20 37 17 40 15 44Z"/>
        </symbol>

        {{-- Lotus leaf seen from above (round pad with a notch and veins) --}}
        <symbol id="pw-pad" viewBox="0 0 60 28">
            <path class="pw-f-leaf-grad" d="M30 14L30 1C46 1 59 7 59 14S46 27 30 27 1 21 1 14 14 1 26 1Z"/>
            <path class="pw-s-leaf-light" d="M30 14L8 9M30 14L4 16M30 14L12 23M30 14L30 26M30 14L48 23M30 14L56 16M30 14L52 8M30 14L40 3"/>
        </symbol>

        {{-- Kamadhenu: an ornamented white cow facing right (jhool, garland, bells, anklets) --}}
        <symbol id="pw-cow" viewBox="0 0 126 92">
            <path class="pw-s-cow-line" d="M21 36C13 46 13 62 15 74"/>
            <path class="pw-f-cow-dark" d="M15 72C12 76 13 83 15 85 17 83 18 76 15 72Z"/>
            {{-- far legs --}}
            <path class="pw-f-cow-shade" d="M35 56L41 56 40 81 41 85 35 85 36 80ZM72 56L78 56 77 81 78 85 72 85 73 80Z"/>
            {{-- body --}}
            <path class="pw-f-cow" d="M20 35C27 26 50 27 72 25C76 18 84 17 88 23C93 25 97 27 101 28L104 26C109 29 114 38 118 46C119 50 115 53 110 51C106 49 102 47 98 46C95 51 92 56 86 60C80 63 70 62 60 62C45 63 32 62 26 58C20 54 18 44 20 35Z"/>
            {{-- near legs --}}
            <path class="pw-f-cow" d="M24 54L32 55 31 80 32 85 25 85 26 80ZM80 56L87 56 86 80 87 85 80 85 81 80Z"/>
            <path class="pw-f-cow-dark" d="M25 82.5h7V86h-7zM80 82.5h7V86h-7zM35 82.5h6V86h-6zM72 82.5h6V86h-6z"/>
            <path class="pw-s-gold" d="M25.5 76h6M80.5 76h6M35.5 76h5M72.5 76h5"/>
            {{-- horn + ear + eye --}}
            <path class="pw-f-gold" d="M103 27C100 20 102 14 107 11 105 16 105 21 106.5 27Z"/>
            <path class="pw-f-cow-shade" d="M101 30C95 29 91 31 89 34 94 35 98 34 101 30Z"/>
            <path class="pw-f-cow-dark" d="M107.5 34.5C109.5 33.5 111.5 34 112.3 35.5 110.5 36.6 108.6 36.4 107.5 34.5Z"/>
            <path class="pw-s-cow-line" d="M106 34.6C109 32.6 112 33.2 113.6 35.6"/>
            <circle class="pw-f-lotus" cx="109.5" cy="29.5" r="1.4"/>
            {{-- jhool: the embroidered blanket --}}
            <path class="pw-f-jhool" d="M40 28.5C52 27.5 62 27 72 25.5 77 21 82 21 85 25L84 40C83 47 82 53 80 57.5 75 55 71 59 66 56.5 61 59 57 55 52 58 47 55 44 59 40 56Z"/>
            <path class="pw-s-gold pw-s-thin" d="M42 31.5C53 30.5 63 30 73 28.5M41 53C46 55 49 51 53 54 57 51 61 55 66 52.5 70 55 74 51 79 53.5"/>
            @foreach ([[48, 38], [58, 36], [68, 34], [53, 46], [63, 44], [73, 42]] as [$x, $y])
                <circle class="pw-f-gold" cx="{{ $x }}" cy="{{ $y }}" r="1.6"/>
                <circle class="pw-f-lotus-light" cx="{{ $x }}" cy="{{ $y }}" r=".6"/>
            @endforeach
            {{-- garland + bell --}}
            <path class="pw-s-garland" d="M92 29C90 38 91 46 96 52"/>
            <path class="pw-s-gold" d="M95 47C92 52 90 56 89 60"/>
            <path class="pw-f-gold" d="M86 60C86 57 92 57 92 60L93 64H85Z"/>
            {{-- painted spots --}}
            <circle class="pw-f-lotus-soft" cx="27" cy="44" r="3"/><circle class="pw-f-lotus-soft" cx="31" cy="51" r="2"/>
            <circle class="pw-f-lotus-soft" cx="94" cy="38" r="1.6"/>
        </symbol>

        {{-- Peacock feather (मोरपीस) --}}
        <symbol id="pw-feather" viewBox="0 0 40 150">
            <path class="pw-s-gold" d="M20 150V40"/>
            @for ($y = 46; $y < 148; $y += 5)
                @php($len = max(4, 15 - ($y - 46) * .11))
                <path class="pw-s-barb" d="M20 {{ $y }}q-{{ $len * .5 }} -3 -{{ $len }} -7M20 {{ $y }}q{{ $len * .5 }} -3 {{ $len }} -7"/>
            @endfor
            <path class="pw-f-barbs" d="M20 4C33 8 38 22 36 36 34 46 27 52 20 54 13 52 6 46 4 36 2 22 7 8 20 4Z"/>
            <ellipse class="pw-f-gold" cx="20" cy="29" rx="12" ry="16"/>
            <ellipse class="pw-f-peacock" cx="20" cy="30" rx="9.5" ry="12.5"/>
            <ellipse class="pw-f-bronze" cx="20" cy="31" rx="6.8" ry="9"/>
            <path class="pw-f-peacock-blue" d="M20 24C25 24 27 29 26 33 25 37 22 39 20 41 18 39 15 37 14 33 13 29 15 24 20 24Z"/>
            <ellipse class="pw-f-ink" cx="20" cy="31.5" rx="2.6" ry="3.6"/>
        </symbol>

        {{-- Kadamba tree canopy with round golden blossoms --}}
        <symbol id="pw-kadamba" viewBox="0 0 200 200">
            <path class="pw-f-trunk" d="M90 200C93 178 93 160 86 140 76 132 66 130 58 124 70 126 80 128 90 134 92 122 90 110 84 100 94 108 98 120 99 134 104 120 110 110 120 102 112 116 106 128 108 140 118 132 130 128 142 126 130 134 118 140 110 152 108 168 108 184 112 200Z"/>
            @foreach ($lobes as [$cx, $cy, $cr])<circle class="pw-f-leaf-deep" cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $cr + 6 }}"/>@endforeach
            @foreach ($leaves as [$x, $y, $r, $k])
                <g transform="translate({{ $x }} {{ $y }}) rotate({{ $r }})"><path class="pw-tree-leaf pw-tree-leaf-{{ $k }}" d="M0 2C-6-3-6-13 0-20 6-13 6-3 0 2Z"/><path class="pw-s-leaf-light" d="M0 0V-16"/></g>
            @endforeach
            @foreach ($blossoms as [$x, $y])
                <circle class="pw-f-blossom" cx="{{ $x }}" cy="{{ $y }}" r="6.2"/>
                <circle class="pw-f-blossom-dots" cx="{{ $x }}" cy="{{ $y }}" r="6.2"/>
            @endforeach
        </symbol>

        <pattern id="pw-p-dots" width="2.4" height="2.4" patternUnits="userSpaceOnUse">
            <circle class="pw-f-blossom" cx="1.2" cy="1.2" r=".7"/>
        </pattern>

        {{-- Lotus pond: water lines, pads, lotuses and buds (tiles horizontally) --}}
        <pattern id="pw-p-pond" width="220" height="96" patternUnits="userSpaceOnUse">
            <path class="pw-s-water" d="M0 70q14-5 28 0t28 0 28 0 28 0 28 0 28 0 28 0 28 0M0 84q14-5 28 0t28 0 28 0 28 0 28 0 28 0 28 0 28 0M14 92q14-5 28 0t28 0 28 0 28 0 28 0 28 0 28 0"/>
            <use href="#pw-bud" x="2" y="22" width="22" height="58"/>
            <use href="#pw-pad" x="10" y="66" width="62" height="29"/>
            <use href="#pw-lotus" x="42" y="12" width="78" height="66"/>
            <use href="#pw-pad" x="96" y="60" width="54" height="25"/>
            <use href="#pw-bud" x="146" y="30" width="20" height="52"/>
            <use href="#pw-pad" x="150" y="70" width="64" height="26"/>
            <use href="#pw-pad" x="-70" y="70" width="64" height="26"/>
            <use href="#pw-lotus" x="168" y="36" width="50" height="42"/>
        </pattern>

        <pattern id="pw-p-pond-sm" href="#pw-p-pond" patternTransform="translate(-40 0) scale(.54)"/>

        {{-- Hanging garland of white jasmine with pink rose and gold tassel --}}
        <pattern id="pw-p-garland" width="72" height="62" patternUnits="userSpaceOnUse">
            <path class="pw-s-string" d="M0 3Q36 40 72 3"/>
            @for ($k = 1; $k < 16; $k++)
                @php($t = $k / 16)
                <ellipse class="pw-f-jasmine" cx="{{ round(72 * $t, 1) }}" cy="{{ round(3 * (1 - $t) ** 2 + 2 * 40 * $t * (1 - $t) + 3 * $t * $t, 1) }}" rx="2.3" ry="2.9"/>
            @endfor
            @foreach ([0, 72] as $x)
                <path class="pw-s-string" d="M{{ $x }} 4V44"/>
                @foreach ([12, 18, 24, 30, 36] as $y)<ellipse class="pw-f-jasmine" cx="{{ $x }}" cy="{{ $y }}" rx="2.1" ry="2.7"/>@endforeach
                <circle class="pw-f-lotus" cx="{{ $x }}" cy="4.5" r="4.4"/><circle class="pw-f-lotus-deep" cx="{{ $x }}" cy="4.5" r="2"/>
                <circle class="pw-f-gold" cx="{{ $x }}" cy="42" r="2.4"/>
                <path class="pw-f-gold" d="M{{ $x - 2.4 }} 43L{{ $x }} 56 {{ $x + 2.4 }} 43Z"/>
            @endforeach
        </pattern>
    </defs>
</svg>
