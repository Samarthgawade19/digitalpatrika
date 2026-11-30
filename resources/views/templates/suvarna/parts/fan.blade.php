{{-- Art-deco fan / half sunburst (gold, currentColor-free so it can take the foil gradient). Optional $class --}}
@php($fanId = 'svf'.substr(md5(($class ?? '').random_int(0, PHP_INT_MAX)), 0, 6))
<svg class="sv-fan {{ $class ?? '' }}" viewBox="0 0 200 104" fill="none" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $fanId }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" style="stop-color:var(--gold-light)"/><stop offset=".45" style="stop-color:var(--gold)"/><stop offset="1" style="stop-color:var(--gold-dark)"/>
        </linearGradient>
    </defs>
    <g stroke="url(#{{ $fanId }})" stroke-width="1.4">
        <path d="M2 102 A98 98 0 0 1 198 102"/>
        <path d="M14 102 A86 86 0 0 1 186 102" stroke-width=".7"/>
        <path d="M40 102 A60 60 0 0 1 160 102"/>
        @foreach (range(1, 11) as $i)
            @php($a = deg2rad(180 - $i * 15))
            <line x1="{{ round(100 + 62 * cos($a), 2) }}" y1="{{ round(102 - 62 * sin($a), 2) }}" x2="{{ round(100 + 84 * cos($a), 2) }}" y2="{{ round(102 - 84 * sin($a), 2) }}"/>
        @endforeach
        @foreach (range(1, 5) as $i)
            @php($a = deg2rad(180 - $i * 30))
            <line x1="{{ round(100 + 26 * cos($a), 2) }}" y1="{{ round(102 - 26 * sin($a), 2) }}" x2="{{ round(100 + 58 * cos($a), 2) }}" y2="{{ round(102 - 58 * sin($a), 2) }}" stroke-width=".8"/>
        @endforeach
    </g>
    <path d="M78 102 A22 22 0 0 1 122 102 Z" fill="url(#{{ $fanId }})"/>
    <path d="M2 102 H198" stroke="url(#{{ $fanId }})" stroke-width="1.6"/>
</svg>
