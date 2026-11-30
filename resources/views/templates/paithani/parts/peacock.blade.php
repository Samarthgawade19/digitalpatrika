{{-- Paithani-style peacock (मोर) woven in zari, facing right. Optional $class (e.g. pt-peacock-flip). --}}
<svg class="pt-peacock {{ $class ?? '' }}" viewBox="0 0 160 140" aria-hidden="true" focusable="false">
    <path class="pt-f-zari" d="M72 78C48 68 18 76 6 98 0 110-1 124 3 137c20 1 42-8 56-22 10-10 16-20 18-28z"/>
    <path class="pt-f-kath" d="M70 84c-18-4-40 4-54 22-5 7-8 15-9 24 16-2 32-11 44-23 9-8 15-15 19-23z"/>
    <path class="pt-s-zari" d="M70 86 16 126M70 86 22 108M71 87 30 119M71 87 40 97M72 88 46 110M72 88 58 91" />
    @foreach ([[16, 126], [22, 108], [30, 119], [40, 97], [46, 110], [58, 91]] as [$x, $y])
        <circle class="pt-f-zari-light" cx="{{ $x }}" cy="{{ $y }}" r="5.2"/>
        <circle class="pt-f-silk" cx="{{ $x }}" cy="{{ $y }}" r="3.3"/>
        <circle class="pt-f-kath-deep" cx="{{ $x }}" cy="{{ $y }}" r="1.6"/>
    @endforeach
    <path class="pt-f-zari" d="M66 86c-4-16 6-28 22-28s24 12 20 26c-4 12-18 18-28 16-8-2-12-6-14-14z"/>
    <path class="pt-f-kath" d="M73 87c4-9 13-14 24-12-4 7-11 13-20 17z"/>
    <path class="pt-s-kath" d="M80 95c6-2 12-6 16-12M76 80c2-5 6-9 11-10"/>
    <path class="pt-f-kath" d="M94 62c2-12 2-22 6-30 3-6 10-8 14-4 3 3 2 8-2 12-4 6-6 14-6 26z"/>
    <path class="pt-f-zari" d="M114 28l11 3-10 3z"/>
    <circle class="pt-f-zari-light" cx="109.5" cy="30" r="1.8"/>
    <path class="pt-s-zari" d="M107 25 103 13M108.5 24.5 108 11M110 25 113 13"/>
    <circle class="pt-f-zari" cx="103" cy="12" r="2"/><circle class="pt-f-zari" cx="108" cy="10" r="2"/><circle class="pt-f-zari" cx="113" cy="12" r="2"/>
    <path class="pt-s-zari pt-s-thick" d="M84 99 82 117M93 99 95 117M76 118h12M90 118h12"/>
</svg>
