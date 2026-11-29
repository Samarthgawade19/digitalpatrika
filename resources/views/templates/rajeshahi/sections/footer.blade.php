<footer class="rj-footer">
    @include('templates.rajeshahi.parts.divider')
    <p class="rj-footer-names">{{ $bride }} <span>❖</span> {{ $groom }}</p>
    @if ($weddingDate)<p class="rj-footer-date">{{ $weddingDate }}</p>@endif
    @include('templates._shared.parts.guest-share')
    @unless ($invitation->plan?->removes_branding)
        <p class="rj-footer-brand"><a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
    @endunless
</footer>
