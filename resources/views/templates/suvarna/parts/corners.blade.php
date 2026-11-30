{{-- Four stepped art-deco corners for a framed box (parent must be position:relative). --}}
@foreach (['tl', 'tr', 'bl', 'br'] as $corner)
    <svg class="sv-corner sv-corner-{{ $corner }}" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
        <path d="M1 39 V14 H14 V1 H39"/><path d="M7 39 V20 H20 V7 H39" stroke-width=".7"/><rect x="1" y="1" width="7" height="7" fill="currentColor" stroke="none"/>
    </svg>
@endforeach
