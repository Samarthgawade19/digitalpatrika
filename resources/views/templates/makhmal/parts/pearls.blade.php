{{-- Cascading pearl strings (मोत्यांच्या माळा) hanging from a gold rod: swags across, strands down both sides. Optional $class, $span (number of swags, 5 by default). --}}
@php
    $span = $span ?? 5;
    $w = $span * 80;
    $swags = [];
    foreach (range(0, $span - 1) as $s) {
        $x0 = $s * 80;
        foreach (range(0, 9) as $k) {
            $t = ($k + .5) / 10;
            $swags[] = [$x0 + $t * 80, 7 + 24 * (1 - (2 * $t - 1) ** 2)];
        }
    }
    $strands = [[10, 15, 0], [42, 11, 1.4], [72, 7, .7], [$w - 72, 7, 1.1], [$w - 42, 11, .3], [$w - 10, 15, 1.8]];
@endphp
<svg class="mk-pearls {{ $class ?? '' }}" viewBox="0 0 {{ $w }} 176" aria-hidden="true" focusable="false">
    <rect class="mk-rod" x="0" y="2" width="{{ $w }}" height="5" rx="2.5"/>
    @foreach ($swags as [$x, $y])
        <circle class="mk-pearl" cx="{{ round($x, 1) }}" cy="{{ round($y, 1) }}" r="3.7"/>
    @endforeach
    @foreach ([1, $span] as $s)
        <g class="mk-drop" style="--d: {{ $s * .6 }}s">
            <circle class="mk-pearl" cx="{{ $s * 80 - 40 }}" cy="39" r="3"/>
            <path class="mk-pearl" d="M{{ $s * 80 - 40 }} 43c-4 6-5 9-5 12a5 5 0 0 0 10 0c0-3-1-6-5-12z"/>
        </g>
    @endforeach
    @foreach ($strands as [$x, $n, $d])
        <g class="mk-strand" style="--d: -{{ $d }}s">
            <path class="mk-cap" d="M{{ $x - 5 }} 6h10l-2 6h-6z"/>
            @foreach (range(0, $n - 1) as $k)
                <circle class="mk-pearl" cx="{{ $x }}" cy="{{ 16 + $k * 9 }}" r="{{ $k === $n - 1 ? 4.6 : 3.8 }}"/>
            @endforeach
            <path class="mk-pearl" d="M{{ $x }} {{ 20 + $n * 9 }}c-5 8-6 11-6 15a6 6 0 0 0 12 0c0-4-1-7-6-15z"/>
        </g>
    @endforeach
</svg>
