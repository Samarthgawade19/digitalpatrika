{{--
    Jharokha arch frame. Shows the hero media ($hero = true), a photo ($photo url) or, without any photo,
    a mirror-work monogram. Optional $class, $alt, $initials (array of 1-2 initials).
--}}
@php($hasMedia = ($hero ?? false) ? (bool) $heroMedia : ! empty($photo))
<div class="shm-arch {{ $class ?? '' }} {{ $hasMedia ? 'shm-arch--photo' : '' }}">
    <div class="shm-arch-window">
        @if ($hero ?? false)
            @include('templates._shared.parts.hero-media')
        @elseif (! empty($photo))
            <img src="{{ $photo }}" alt="{{ $alt ?? '' }}" loading="lazy">
        @endif
        @unless ($hasMedia)
            <span class="shm-monogram" aria-hidden="true">
                @foreach ($initials ?? [] as $i => $initial)
                    @if ($i > 0)<span class="shm-monogram-sep">✦</span>@endif
                    <span class="shm-monogram-l">{{ $initial }}</span>
                @endforeach
            </span>
        @endunless
    </div>
    @include('templates.sheeshmahal.parts.arch-art')
</div>
