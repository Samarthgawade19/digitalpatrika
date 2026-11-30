{{-- Marigold wreath ring (frames a portrait or monogram). --}}
@php
    $wFlowers = [];
    $n = 20;
    for ($i = 0; $i < $n; $i++) {
        $a = 2 * M_PI * $i / $n;
        $wFlowers[] = [round(100 + cos($a) * 78, 2), round(100 + sin($a) * 78, 2), $i];
    }
    $wLeaves = [];
    for ($i = 0; $i < $n; $i += 2) {
        $a = 2 * M_PI * ($i + 0.5) / $n;
        $wLeaves[] = [round(100 + cos($a) * 82, 2), round(100 + sin($a) * 82, 2), round(rad2deg($a) - 90, 1)];
    }
@endphp
<svg class="mg-wreath" viewBox="0 0 200 200" overflow="visible" aria-hidden="true" focusable="false">
    @foreach ($wLeaves as [$x, $y, $deg])
        <g transform="translate({{ $x }} {{ $y }}) rotate({{ $deg }})">
            <use href="#mg-mango" x="-5" y="0" width="10" height="20" class="mg-l-light"/>
        </g>
    @endforeach
    @foreach ($wFlowers as [$x, $y, $i])
        <use href="#mg-flower" x="{{ $x - 11 }}" y="{{ $y - 11 }}" width="22" height="22" class="{{ ['mg-f-orange', 'mg-f-yellow', 'mg-f-orange', 'mg-f-red'][$i % 4] }}"/>
    @endforeach
</svg>
