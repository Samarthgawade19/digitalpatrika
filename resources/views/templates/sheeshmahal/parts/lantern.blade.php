{{-- Hanging glass lantern (कंदील) with a mirror frame and a glowing flame. $len = chain length; optional $class, $delay. --}}
@php($l = $len ?? 60)
<svg class="shm-lantern {{ $class ?? '' }}" viewBox="0 0 60 {{ $l + 92 }}" style="--d: {{ $delay ?? 0 }}s" aria-hidden="true" focusable="false">
    <circle class="shm-lantern-glow" cx="30" cy="{{ $l + 40 }}" r="30"/>
    <path class="shm-lantern-chain" d="M30 0V{{ $l + 2 }}"/>
    <circle class="shm-lantern-metal" cx="30" cy="{{ $l + 4 }}" r="3.2"/>
    <path class="shm-lantern-metal" d="M16 {{ $l + 18 }}Q30 {{ $l + 2 }} 44 {{ $l + 18 }}z"/>
    <rect class="shm-lantern-metal" x="13" y="{{ $l + 17 }}" width="34" height="4" rx="1.5"/>
    <path class="shm-lantern-side" d="M15 {{ $l + 21 }}h8v36h-8l-2-4V{{ $l + 25 }}z"/>
    <path class="shm-lantern-side" d="M45 {{ $l + 21 }}h-8v36h8l2-4V{{ $l + 25 }}z"/>
    <rect class="shm-lantern-face" x="23" y="{{ $l + 21 }}" width="14" height="36"/>
    <ellipse class="shm-lantern-flame" cx="30" cy="{{ $l + 42 }}" rx="3.4" ry="7"/>
    <path class="shm-lantern-frame" d="M23 {{ $l + 21 }}v36M37 {{ $l + 21 }}v36M13 {{ $l + 39 }}h34"/>
    <rect class="shm-lantern-metal" x="13" y="{{ $l + 57 }}" width="34" height="4" rx="1.5"/>
    <path class="shm-lantern-metal" d="M16 {{ $l + 61 }}Q30 {{ $l + 76 }} 44 {{ $l + 61 }}z"/>
    <path class="shm-lantern-drop" d="M30 {{ $l + 72 }}c-4 7-5 10-5 13a5 5 0 0 0 10 0c0-3-1-6-5-13z"/>
</svg>
