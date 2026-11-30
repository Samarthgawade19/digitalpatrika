{{-- Banana leaf (केळीचे पान) rising from the bottom. Optional $class. --}}
@php
    $veins = [];
    for ($i = 0; $i < 24; $i++) {
        $y = 384 - $i * 15.5;
        $mx = 60 - (400 - $y) / 400 * 10;              // midrib x at this height
        $spread = sin(M_PI * min(1, (400 - $y) / 380)) * 40 + 6;
        $veins[] = [round($mx, 1), round($y, 1), round($mx - $spread, 1), round($y - 26, 1), round($mx + $spread, 1)];
    }
@endphp
<svg class="mg-banana {{ $class ?? '' }}" viewBox="0 0 120 400" preserveAspectRatio="xMidYMax meet" aria-hidden="true" focusable="false">
    <path d="M60 400 C22 330 4 210 18 110 C26 56 40 22 50 0 C72 34 98 96 104 186 C110 286 88 350 60 400 Z" fill="url(#mg-banana-g)"/>
    <g class="mg-banana-veins">
        @foreach ($veins as [$mx, $y, $lx, $ly, $rx])
            <path d="M{{ $mx }} {{ $y }} Q{{ ($mx + $lx) / 2 }} {{ $y - 6 }} {{ $lx }} {{ $ly }} M{{ $mx }} {{ $y }} Q{{ ($mx + $rx) / 2 }} {{ $y - 6 }} {{ $rx }} {{ $ly }}"/>
        @endforeach
    </g>
    <path d="M60 400 C56 300 52 150 50 2" class="mg-banana-rib"/>
    {{-- natural tears in the blade --}}
    <path d="M20 190 L40 172 M16 250 L36 236 M100 150 L78 136 M104 230 L80 218" class="mg-banana-tear"/>
</svg>
