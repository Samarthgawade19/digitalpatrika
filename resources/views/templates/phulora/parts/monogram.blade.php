{{--
    Initials monogram (photo fallback). Expects $names (list of display names).
    Initial::of keeps conjunct initials such as "श्री" whole.
--}}
@php
    $pfInitials = collect($names)->map(fn ($name) => \App\Support\Initial::of($name))->filter()->values();
@endphp
<span class="pf-monogram {{ $class ?? '' }}" aria-hidden="true">
    @foreach ($pfInitials as $i => $letter)
        @if ($i > 0)<span class="pf-monogram-amp">&amp;</span>@endif
        <span class="pf-monogram-letter">{{ $letter }}</span>
    @endforeach
</span>
