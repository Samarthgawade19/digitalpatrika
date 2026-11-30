{{-- Gold monogram fallback when no photo exists. Expects $letters (array of 1-2 strings); optional $class --}}
<div class="sv-monogram {{ $class ?? '' }}" aria-hidden="true">
    <span class="sv-monogram-rays"></span>
    <span class="sv-monogram-text">
        @foreach ($letters as $i => $letter)
            @if ($i > 0)<span class="sv-monogram-amp">&amp;</span>@endif
            <span class="sv-foil">{{ $letter }}</span>
        @endforeach
    </span>
</div>
