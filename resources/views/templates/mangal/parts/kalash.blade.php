{{-- Kalash with mango leaves, coconut and swastik. Optional $class. --}}
<svg class="mg-kalash {{ $class ?? '' }}" viewBox="0 -4 120 144" aria-hidden="true" focusable="false">
    {{-- mango leaves fanning out --}}
    @foreach ([-72, -48, -24, 0, 24, 48, 72] as $j => $deg)
        <g transform="translate(60 52) rotate({{ $deg + 180 }})">
            <use href="#mg-mango" x="-8" y="0" width="16" height="50" class="{{ $j % 2 ? 'mg-l-dark' : 'mg-l-light' }}"/>
        </g>
    @endforeach
    {{-- coconut --}}
    <ellipse cx="60" cy="40" rx="15" ry="19" class="mg-coconut"/>
    <path d="M52 26 C56 20 64 20 68 26" class="mg-coconut-line"/>
    <path d="M60 21 C58 12 54 8 50 6 M60 21 C62 12 66 8 70 6 M60 21 V8" class="mg-coconut-tuft"/>
    {{-- rim --}}
    <rect x="38" y="56" width="44" height="9" rx="4.5" fill="url(#mg-gold-g)"/>
    {{-- pot body --}}
    <path d="M42 65 C16 80 14 120 42 134 H78 C106 120 104 80 78 65 Z" fill="url(#mg-gold-g)" class="mg-pot"/>
    <path d="M27 80 C45 85 75 85 93 80" class="mg-pot-band"/>
    <path d="M25 122 C42 127 78 127 95 122" class="mg-pot-band mg-pot-band--thin"/>
    @foreach ([30, 42, 54, 66, 78, 90] as $x)<circle cx="{{ $x }}" cy="{{ 83 + abs($x - 60) * -0.06 }}" r="1.6" class="mg-pot-dot"/>@endforeach
    {{-- swastik --}}
    <g class="mg-swastik" transform="translate(60 103) scale(.95)">
        <path d="M0 0 V-11 H9 M0 0 H11 V9 M0 0 V11 H-9 M0 0 H-11 V-9"/>
        <circle cx="5" cy="-5" r="1.6"/><circle cx="5" cy="5" r="1.6"/><circle cx="-5" cy="5" r="1.6"/><circle cx="-5" cy="-5" r="1.6"/>
    </g>
    <ellipse cx="60" cy="135" rx="22" ry="3.5" class="mg-pot-base"/>
</svg>
