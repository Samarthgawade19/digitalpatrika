<footer class="inv-footer">
    <p class="inv-footer-names">{{ $bride }} ❤ {{ $groom }}</p>
    @if ($weddingDate)<p class="inv-footer-date">{{ $weddingDate }}</p>@endif
    @include('templates._shared.parts.guest-share')
    @unless ($invitation->plan?->removes_branding)
        <p class="inv-footer-brand"><a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
    @endunless
</footer>
