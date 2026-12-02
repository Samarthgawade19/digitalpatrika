{{-- Circular photo in a henna lace ring. Expects $photo (url|null), $alt, $initial; optional $class. --}}
<div class="mh-frame {{ $class ?? '' }}">
    <div class="mh-frame-photo">
        @if ($photo)
            <img src="{{ $photo }}" alt="{{ $alt }}" loading="lazy">
        @else
            @include('templates.mehendi.parts.art', ['art' => 'rosette', 'class' => 'mh-frame-rosette'])
            <span class="mh-initial" aria-hidden="true">{{ $initial }}</span>
        @endif
    </div>
    @include('templates.mehendi.parts.art', ['art' => 'ring', 'class' => 'mh-frame-ring'])
</div>
