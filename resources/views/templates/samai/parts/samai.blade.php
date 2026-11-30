{{-- Brass समई (standing oil lamp) with five flickering flames. Optional $class. --}}
<div class="sm-samai {{ $class ?? '' }}" aria-hidden="true">
    <svg viewBox="0 0 100 240" focusable="false">
        <path class="sm-bl" d="M50 4c7 9 7 18 0 25-7-7-7-16 0-25z"/>
        <circle class="sm-b" cx="50" cy="32" r="4.5"/>
        <rect class="sm-b" x="47" y="35" width="6" height="42"/>
        <ellipse class="sm-bl" cx="50" cy="52" rx="7" ry="3"/>
        <ellipse class="sm-bd" cx="50" cy="80" rx="42" ry="8"/>
        <path class="sm-b" d="M8 81c4 16 80 16 84 0z"/>
        <path class="sm-bl" d="M8 81c10 4 74 4 84 0" fill="none" stroke-width="1.8"/>
        @foreach ([12, 31, 50, 69, 88] as $x)
            <path class="sm-b" d="M{{ $x - 5 }} 85l5-8 5 8z"/>
        @endforeach
        <rect class="sm-b" x="46" y="94" width="8" height="102"/>
        <rect class="sm-bl" x="47.5" y="94" width="1.6" height="102"/>
        <ellipse class="sm-b" cx="50" cy="112" rx="10" ry="4"/>
        <ellipse class="sm-bd" cx="50" cy="142" rx="14" ry="5.5"/>
        <ellipse class="sm-bl" cx="50" cy="140" rx="12" ry="3.4"/>
        <ellipse class="sm-b" cx="50" cy="172" rx="10" ry="4"/>
        <path class="sm-b" d="M20 224c8-16 18-22 26-28h8c8 6 18 12 26 28z"/>
        <path class="sm-bl" d="M26 220c6-10 13-15 21-20" fill="none" stroke-width="1.6"/>
        <ellipse class="sm-bd" cx="50" cy="226" rx="34" ry="7"/>
        <ellipse class="sm-bl" cx="50" cy="224" rx="30" ry="3"/>
    </svg>
    @for ($f = 0; $f < 5; $f++)
        @include('templates.samai.parts.flame')
    @endfor
</div>
