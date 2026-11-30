{{-- Layered rangoli mandala (radial petals and dots). Optional $class. Centre is left open for a photo / monogram. --}}
@php
    $rgPetal = function (float $r1, float $r2, float $w, bool $round = false): string {
        $d = $r2 - $r1;
        if ($round) {
            return sprintf('M0 %1$.1f C%2$.1f %3$.1f %4$.1f %5$.1f 0 %5$.1f C%6$.1f %5$.1f %7$.1f %3$.1f 0 %1$.1f Z',
                -$r1, $w * 1.25, -($r1 + 0.2 * $d), $w * 1.1, -$r2, -$w * 1.1, -$w * 1.25);
        }
        return sprintf('M0 %1$.1f C%2$.1f %3$.1f %4$.1f %5$.1f 0 %6$.1f C%7$.1f %5$.1f %8$.1f %3$.1f 0 %1$.1f Z',
            -$r1, $w, -($r1 + 0.25 * $d), $w * 0.7, -($r1 + 0.75 * $d), -$r2, -$w * 0.7, -$w);
    };
    $outer = $rgPetal(152, 198, 17);
    $outerIn = $rgPetal(160, 188, 6.5);
    $mid = $rgPetal(119, 160, 19, true);
    $midIn = $rgPetal(125, 151, 10, true);
    $inner = $rgPetal(84, 113, 13);
    $innerSm = $rgPetal(86, 104, 6);
@endphp
<svg class="rg-mandala {{ $class ?? '' }}" viewBox="-200 -200 400 400" aria-hidden="true" focusable="false">
    <circle r="198" class="rg-halo"/>
    <circle r="150" class="rg-line rg-line--a"/>
    <circle r="166" class="rg-line rg-line--b"/>
    <g class="rg-ring rg-ring--1">
        @for ($i = 0; $i < 24; $i++)
            <path d="{{ $outer }}" transform="rotate({{ $i * 15 }})" class="{{ $i % 2 ? 'rg-fill-5' : 'rg-fill-1' }}"/>
            <path d="{{ $outerIn }}" transform="rotate({{ $i * 15 }})" class="rg-fill-4"/>
            <circle cx="0" cy="-157" r="3" transform="rotate({{ $i * 15 + 7.5 }})" class="rg-fill-2"/>
        @endfor
    </g>
    <g class="rg-ring rg-ring--2">
        @for ($i = 0; $i < 16; $i++)
            <path d="{{ $mid }}" transform="rotate({{ $i * 22.5 }})" class="rg-fill-3"/>
            <path d="{{ $midIn }}" transform="rotate({{ $i * 22.5 }})" class="rg-fill-4"/>
            <circle cx="0" cy="-133" r="3.2" transform="rotate({{ $i * 22.5 }})" class="rg-fill-1"/>
        @endfor
    </g>
    <g class="rg-ring rg-ring--3">
        @for ($i = 0; $i < 40; $i++)
            <circle cx="0" cy="-117" r="3.6" transform="rotate({{ $i * 9 }})" class="{{ $i % 2 ? 'rg-fill-1' : 'rg-fill-2' }}"/>
        @endfor
    </g>
    <g class="rg-ring rg-ring--4">
        @for ($i = 0; $i < 12; $i++)
            <path d="{{ $inner }}" transform="rotate({{ $i * 30 }})" class="rg-fill-2"/>
            <path d="{{ $innerSm }}" transform="rotate({{ $i * 30 + 15 }})" class="rg-fill-4"/>
        @endfor
    </g>
    <circle r="84" class="rg-core"/>
    <circle r="78" class="rg-core-dash"/>
</svg>
