{{-- Small rangoli petal ring framing a portrait. Optional $class. --}}
@php
    $prPetal = sprintf('M0 -66 C24 -72 22 -96 0 -97 C-22 -96 -24 -72 0 -66 Z');
    $prIn = sprintf('M0 -70 C10 -74 10 -90 0 -91 C-10 -90 -10 -74 0 -70 Z');
@endphp
<svg class="rg-petal-ring {{ $class ?? '' }}" viewBox="-100 -100 200 200" aria-hidden="true" focusable="false">
    <g class="rg-ring rg-ring--pr">
        @for ($i = 0; $i < 14; $i++)
            <path d="{{ $prPetal }}" transform="rotate({{ $i * (360 / 14) }})" class="rg-pr-a"/>
            <path d="{{ $prIn }}" transform="rotate({{ $i * (360 / 14) }})" class="rg-pr-b"/>
            <circle cx="0" cy="-70" r="3" transform="rotate({{ $i * (360 / 14) + 180 / 14 }})" class="rg-pr-c"/>
        @endfor
    </g>
</svg>
