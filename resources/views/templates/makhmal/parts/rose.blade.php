{{-- Gold-foil rose spray: a full rose, two smaller roses and fanned leaves. Optional $class. --}}
@php
    $rose = function ($r) {
        $petals = [];
        foreach (range(0, 5) as $k) {
            $a = deg2rad(-90 + $k * 60);
            $petals[] = [round(cos($a) * $r * .52, 1), round(sin($a) * $r * .52, 1)];
        }
        return $petals;
    };
@endphp
<svg class="mk-rose {{ $class ?? '' }}" viewBox="0 0 240 110" aria-hidden="true" focusable="false">
    <g class="mk-leaves">
        <path d="M118 66C96 52 66 52 40 70c26 12 54 12 78-4z"/><path d="M122 66c22-14 52-14 78 4-26 12-54 12-78-4z"/>
        <path d="M112 74C98 84 86 96 80 108c16-2 30-12 32-34z"/><path d="M128 74c14 10 26 22 32 34-16-2-30-12-32-34z"/>
        <path d="M40 74C28 66 14 66 2 74c12 8 26 8 38 0z"/><path d="M200 74c12-8 26-8 38 0-12 8-26 8-38 0z"/>
    </g>
    <g class="mk-veins">
        <path d="M116 66C96 60 72 62 48 70M124 66c20-6 44-4 68 4M112 76 84 104M128 76l28 28M40 74H8M200 74h32"/>
    </g>
    @foreach ([[56, 62, 17], [184, 62, 17], [120, 48, 36]] as [$cx, $cy, $r])
        <g transform="translate({{ $cx }} {{ $cy }})">
            @foreach ($rose($r) as [$x, $y])
                <circle class="mk-petal" cx="{{ $x }}" cy="{{ $y }}" r="{{ round($r * .55, 1) }}"/>
            @endforeach
            <circle class="mk-petal mk-petal-in" r="{{ round($r * .66, 1) }}"/>
            <path class="mk-petal mk-petal-cup" d="M{{ -$r * .58 }} {{ $r * .05 }}c0 {{ $r * .42 }} {{ $r * 1.16 }} {{ $r * .42 }} {{ $r * 1.16 }} 0c{{ -$r * .2 }} {{ $r * .16 }} {{ -$r * .96 }} {{ $r * .16 }} {{ -$r * 1.16 }} 0z"/>
            <path class="mk-swirl" d="M{{ $r * .06 }} {{ -$r * .06 }}a{{ $r * .12 }} {{ $r * .12 }} 0 1 0 {{ $r * .14 }} {{ $r * .14 }}a{{ $r * .26 }} {{ $r * .26 }} 0 0 0 {{ -$r * .34 }} {{ -$r * .4 }}a{{ $r * .4 }} {{ $r * .4 }} 0 0 0 {{ -$r * .3 }} {{ $r * .58 }}"/>
        </g>
    @endforeach
    <circle class="mk-pearl" cx="96" cy="94" r="4"/><circle class="mk-pearl" cx="144" cy="94" r="4"/><circle class="mk-pearl" cx="120" cy="100" r="4.8"/>
</svg>
