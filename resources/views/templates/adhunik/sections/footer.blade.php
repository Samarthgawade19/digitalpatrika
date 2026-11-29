<footer class="ad-footer">
    @include('templates.adhunik.parts.sprig')
    <p class="ad-footer-names">{{ $bride }} <span>&</span> {{ $groom }}</p>
    @if ($weddingDate)<p class="ad-footer-date">{{ $weddingDate }}</p>@endif
    @include('templates._shared.parts.guest-share')
    @unless ($invitation->plan?->removes_branding)
        <p class="ad-footer-brand"><a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
    @endunless
</footer>
