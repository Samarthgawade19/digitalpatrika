{{--
    Gold oval frame with a pearl border. Shows the hero media ($hero = true), a photo ($photo url) or,
    without any photo, a velvet monogram. Optional $class, $alt, $initials (array of 1-2 initials).
--}}
@php
    $pearls = [];
    foreach (range(0, 63) as $k) {
        $a = 2 * M_PI * $k / 64;
        $pearls[] = [round(120 + 111 * cos($a), 1), round(155 + 146 * sin($a), 1)];
    }
    $hasMedia = ($hero ?? false) ? (bool) $heroMedia : ! empty($photo);
@endphp
<div class="mk-frame {{ $class ?? '' }} {{ $hasMedia ? 'mk-frame--photo' : '' }}">
    <div class="mk-frame-photo">
        @if ($hero ?? false)
            @include('templates._shared.parts.hero-media')
        @elseif (! empty($photo))
            <img src="{{ $photo }}" alt="{{ $alt ?? '' }}" loading="lazy">
        @endif
        @unless ($hasMedia)
            <span class="mk-monogram" aria-hidden="true">
                @foreach ($initials ?? [] as $i => $initial)
                    @if ($i > 0)<span class="mk-monogram-amp">❦</span>@endif
                    <span class="mk-monogram-l">{{ $initial }}</span>
                @endforeach
            </span>
        @endunless
    </div>
    <svg class="mk-frame-art" viewBox="0 0 240 310" aria-hidden="true" focusable="false">
        <ellipse class="mk-frame-rim" cx="120" cy="155" rx="102" ry="137"/>
        <ellipse class="mk-frame-line" cx="120" cy="155" rx="119" ry="154"/>
        @foreach ($pearls as [$x, $y])
            <circle class="mk-pearl" cx="{{ $x }}" cy="{{ $y }}" r="4.4"/>
        @endforeach
    </svg>
</div>
