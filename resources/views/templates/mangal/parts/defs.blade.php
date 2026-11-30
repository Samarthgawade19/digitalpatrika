{{-- Reusable SVG symbols for Mangal: marigold flower, mango leaf, banana-leaf gradient. Included once per page. --}}
@php
    $mgRing = function (int $n, float $r, float $size, float $offset = 0) {
        $out = [];
        for ($i = 0; $i < $n; $i++) {
            $a = deg2rad($offset + 360 / $n * $i);
            $out[] = [round(cos($a) * $r, 2), round(sin($a) * $r, 2), $size];
        }
        return $out;
    };

    $tw = 96; // tile width
    $swag = [];
    for ($x = 0; $x <= $tw; $x += 8) {
        $swag[] = [$x, round(16 + 30 * (1 - sin(M_PI * $x / $tw)), 2)];
    }
@endphp
<svg class="mg-defs" width="0" height="0" aria-hidden="true" focusable="false">
    <defs>
        {{-- Marigold: ruffled rings of petals; colours via --f1/--f2/--f3 (inherit through <use>) --}}
        <symbol id="mg-flower" viewBox="-12 -12 24 24" overflow="visible">
            <circle r="11" class="mg-p0"/>
            @foreach ($mgRing(12, 8, 3.4) as [$x, $y, $s])<circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $s }}" class="mg-p1"/>@endforeach
            @foreach ($mgRing(9, 5, 2.9, 20) as [$x, $y, $s])<circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $s }}" class="mg-p2"/>@endforeach
            @foreach ($mgRing(6, 2.3, 2, 10) as [$x, $y, $s])<circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $s }}" class="mg-p3"/>@endforeach
            <circle r="1.4" class="mg-p4"/>
        </symbol>
        {{-- Mango leaf hanging down from (7,0) --}}
        <symbol id="mg-mango" viewBox="0 0 14 42" overflow="visible">
            <path d="M7 0 C15 9 14 27 7 42 C0 27 -1 9 7 0 Z" class="mg-leaf"/>
            <path d="M7 2 V39" class="mg-rib"/>
        </symbol>
        <linearGradient id="mg-banana-g" x1="0" y1="1" x2="0.4" y2="0">
            <stop offset="0" class="mg-stop-dark"/>
            <stop offset=".55" class="mg-stop-mid"/>
            <stop offset="1" class="mg-stop-light"/>
        </linearGradient>
        <linearGradient id="mg-gold-g" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#fff1b8"/>
            <stop offset=".45" stop-color="#e7b43c"/>
            <stop offset="1" stop-color="#a8701a"/>
        </linearGradient>
        {{-- Toran tile: mango leaves, marigold swag and a tassel; repeated by parts/toran --}}
        <pattern id="mg-toran-tile" width="{{ $tw }}" height="124" patternUnits="userSpaceOnUse">
            {{-- mango leaves hanging from the thread --}}
            @foreach ([12, 36, 60, 84] as $j => $x)
                <use href="#mg-mango" x="{{ $x - 7 }}" y="2" width="14" height="40" class="{{ $j % 2 ? 'mg-l-dark' : 'mg-l-light' }}"/>
            @endforeach
            {{-- marigold swag, dipping between tassels --}}
            @foreach ($swag as $i => [$x, $y])
                <use href="#mg-flower" x="{{ $x - 6.5 }}" y="{{ $y - 6.5 }}" width="13" height="13" class="{{ $i % 2 ? 'mg-f-yellow' : 'mg-f-orange' }}"/>
            @endforeach
            {{-- tassel (laDi) in the middle of the tile --}}
            @foreach ([28, 40, 52, 64] as $j => $y)
                <use href="#mg-flower" x="{{ 48 - 6 }}" y="{{ $y - 6 }}" width="12" height="12" class="{{ $j % 2 ? 'mg-f-orange' : 'mg-f-red' }}"/>
            @endforeach
            <path d="M48 70 L52 80 L48 92 L44 80 Z" class="mg-tassel-leaf"/>
            <circle cx="48" cy="96" r="3" class="mg-bead"/>
            @foreach ([0, 24, 48, 72, 96] as $x)
                <use href="#mg-flower" x="{{ $x - 6 }}" y="0" width="12" height="12" class="mg-f-red"/>
            @endforeach
        </pattern>
    </defs>
</svg>
