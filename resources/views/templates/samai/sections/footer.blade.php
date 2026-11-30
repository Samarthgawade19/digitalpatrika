<footer class="sm-footer">
    @include('templates.samai.parts.diyas', ['count' => 7, 'class' => 'sm-diyas-footer'])
    @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
        <p class="sm-footer-label">{{ __('invitation.with_love') }}</p>
        <p class="sm-footer-closing">{{ $invitation->closing_names_mr }}</p>
    @endif
    <p class="sm-footer-names">{{ $bride }} <span aria-hidden="true">✦</span> {{ $groom }}</p>
    @if ($weddingDate)<p class="sm-footer-date">{{ $weddingDate }}</p>@endif
    @include('templates._shared.parts.guest-share')
    @unless ($invitation->plan?->removes_branding)
        <p class="sm-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
    @endunless
</footer>
