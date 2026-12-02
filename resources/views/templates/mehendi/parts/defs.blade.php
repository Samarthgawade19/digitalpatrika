{{--
    Henna (मेंदी) artwork, defined once per page and reused with <use href="#…">.
    Every line is drawn in var(--line) through the mh-* classes, so a palette can flip
    henna-on-ivory to ivory-lace-on-maroon. Dotted rows are dashed strokes with round caps (0-length dashes).
--}}
@php
    // A pointed petal from radius $r1 to $r2 (pointing up from the centre), half-width $w.
    $petal = function ($r1, $r2, $w, $bulge = .32) {
        $h = $r2 - $r1;
        return sprintf('M0 %1$sC%2$s %3$s %4$s %5$s 0 %6$sC%7$s %5$s %8$s %3$s 0 %1$sZ',
            -$r1, $w, -$r1 - $h * $bulge, $w * .5, -$r2 + $h * .22, -$r2, -$w * .5, -$w);
    };
    // A round-ended teardrop petal.
    $drop = fn ($r1, $r2, $w) => sprintf('M0 %1$sC%2$s %3$s %2$s %4$s 0 %4$sC%5$s %4$s %5$s %3$s 0 %1$sZ',
        -$r1, $w, -$r1 - ($r2 - $r1) * .45, -$r2, -$w);
    // A ring of n outward scallops at radius $r.
    $scallops = function ($r, $n) {
        $a = $r * sin(M_PI / $n);
        $y = -$r * cos(M_PI / $n);
        return sprintf('M%1$s %2$sA%3$s %3$s 0 0 1 %4$s %2$s', round(-$a, 2), round($y, 2), round($a, 2), round($a, 2));
    };
    $rot = fn ($n, $offset = 0) => array_map(fn ($i) => round($i * 360 / $n + $offset, 2), range(0, $n - 1));
@endphp
<svg class="mh-defs" width="0" height="0" aria-hidden="true" focusable="false">
    <defs>
        <pattern id="mh-p-net" width="6" height="6" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <path class="mh-net-line" d="M0 0H6M0 0V6"/>
        </pattern>
        <pattern id="mh-p-fine" width="4" height="4" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <path class="mh-net-line" d="M0 0H4"/>
        </pattern>

        {{-- Large bridal mandala (viewBox -200 -200 400 400) --}}
        <symbol id="mh-mandala" viewBox="-200 -200 400 400">
            {{-- centre --}}
            <circle class="mh-l mh-wash" r="15"/>
            @foreach ($rot(6) as $a)<path class="mh-l" transform="rotate({{ $a }})" d="{{ $drop(2, 12, 3.6) }}"/>@endforeach
            <circle class="mh-fill" r="2.4"/>
            @foreach ($rot(8) as $a)
                <g transform="rotate({{ $a }})"><path class="mh-l mh-wash" d="{{ $drop(18, 42, 10) }}"/><path class="mh-l mh-thin" d="{{ $drop(23, 36, 5) }}"/><circle class="mh-fill" cy="-46" r="1.8"/></g>
            @endforeach
            <circle class="mh-l" r="50"/>
            <circle class="mh-dots" r="54"/>
            {{-- lattice petals --}}
            @foreach ($rot(16) as $a)
                <g transform="rotate({{ $a }})"><path class="mh-l mh-net" d="{{ $petal(58, 92, 11) }}"/><circle class="mh-fill" cy="-96" r="1.6"/></g>
            @endforeach
            @foreach ($rot(16, 11.25) as $a)<circle class="mh-fill" transform="rotate({{ $a }})" cy="-84" r="1.4"/>@endforeach
            <circle class="mh-l" r="101"/><circle class="mh-l mh-thin" r="104"/>
            {{-- scallop ring with dots --}}
            @foreach ($rot(36) as $a)
                <g transform="rotate({{ $a }})"><path class="mh-l" d="{{ $scallops(105, 36) }}"/><circle class="mh-fill" cy="-110" r="1.3"/></g>
            @endforeach
            {{-- lattice band --}}
            <path class="mh-l mh-net" fill-rule="evenodd" d="M0 -128A128 128 0 1 1 0 128A128 128 0 1 1 0 -128ZM0 -117A117 117 0 1 0 0 117A117 117 0 1 0 0 -117Z"/>
            <circle class="mh-dots mh-dots-sm" r="132.5"/>
            {{-- pointed lattice petals peeking out behind the big petals --}}
            @foreach ($rot(16, 11.25) as $a)
                <g transform="rotate({{ $a }})">
                    <path class="mh-l mh-paper" d="{{ $petal(132, 194, 17, .4) }}"/>
                    <path class="mh-l mh-thin mh-net" d="{{ $petal(150, 186, 9, .4) }}"/>
                    <circle class="mh-fill" cy="-198" r="1.5"/>
                </g>
            @endforeach
            {{-- outer ring of big rounded petals: dotted contour, wash, hatched and plain inner petals, dotted vein --}}
            @foreach ($rot(16) as $a)
                <g transform="rotate({{ $a }})">
                    <path class="mh-dots mh-dots-xs" d="{{ $drop(129, 186, 31) }}"/>
                    <path class="mh-l mh-wash" d="{{ $drop(132, 182, 27) }}"/>
                    <path class="mh-l mh-thin mh-fine" d="{{ $drop(138, 174, 19) }}"/>
                    <path class="mh-l mh-thin mh-paper" d="{{ $drop(145, 166, 10) }}"/>
                    <path class="mh-dots mh-dots-xs" d="M0 -150V-162"/>
                    <circle class="mh-l mh-thin mh-paper" cy="-140" r="3.2"/><circle class="mh-fill" cy="-140" r="1.2"/>
                </g>
            @endforeach
        </symbol>

        {{-- Small rosette (viewBox -50 -50 100 100) --}}
        <symbol id="mh-rosette" viewBox="-50 -50 100 100">
            <circle class="mh-l mh-wash" r="9"/><circle class="mh-fill" r="2.6"/>
            @foreach ($rot(8) as $a)<g transform="rotate({{ $a }})"><path class="mh-l mh-net" d="{{ $petal(11, 34, 7) }}"/><circle class="mh-fill" cy="-39" r="1.6"/></g>@endforeach
            @foreach ($rot(8, 22.5) as $a)<path class="mh-l mh-thin" transform="rotate({{ $a }})" d="{{ $drop(14, 26, 4) }}"/>@endforeach
            <circle class="mh-dots" r="44"/>
        </symbol>

        {{-- Paisley / कोयरी (viewBox 0 0 64 96) --}}
        <symbol id="mh-paisley" viewBox="0 0 64 96">
            <path class="mh-dots" d="M31 93C7 85 0 54 12 32 20 18 38 9 50 2 47 13 55 21 58 36 62 61 51 86 31 93Z"/>
            <path class="mh-l mh-wash" d="M31 88C11 81 5 55 15 35 22 22 37 14 46 9 44 18 50 25 53 38 56 60 47 82 31 88Z"/>
            <path class="mh-l mh-net" d="M31 80C16 74 12 55 19 40 24 30 34 24 40 21 39 28 44 33 46 43 48 60 42 75 31 80Z"/>
            <path class="mh-l mh-paper" d="M31 72C21 68 18 56 23 46 26 40 32 36 36 34 36 39 39 43 40 50 41 61 37 69 31 72Z"/>
            <circle class="mh-l mh-thin" cx="31" cy="56" r="6"/>
            @foreach ($rot(8) as $a)<path class="mh-l mh-thin" transform="translate(31 56) rotate({{ $a }})" d="{{ $drop(6.5, 11, 2.2) }}"/>@endforeach
            <circle class="mh-fill" cx="31" cy="56" r="2"/>
            <path class="mh-l" d="M46 9C52 5 58 6 59 11 60 15 56 17 53 15"/>
        </symbol>

        {{-- Lace ring around circular photos (viewBox -150 -150 300 300; photo radius 100) --}}
        <symbol id="mh-ring" viewBox="-150 -150 300 300">
            <path class="mh-l mh-net" fill-rule="evenodd" d="M0 -116A116 116 0 1 1 0 116A116 116 0 1 1 0 -116ZM0 -104A104 104 0 1 0 0 104A104 104 0 1 0 0 -104Z"/>
            <circle class="mh-l mh-strong" r="101"/>
            <circle class="mh-l" r="118"/>
            @foreach ($rot(30) as $a)
                <g transform="rotate({{ $a }})"><path class="mh-l" d="{{ $scallops(119, 30) }}"/><circle class="mh-fill" cy="-125" r="1.6"/></g>
            @endforeach
            @foreach ($rot(15, 6) as $a)
                <g transform="rotate({{ $a }})"><path class="mh-l mh-wash" d="{{ $drop(133, 145, 4) }}"/><circle class="mh-fill" cy="-149" r="1.2"/></g>
            @endforeach
        </symbol>
    </defs>
</svg>
