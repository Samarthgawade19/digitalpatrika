<footer class="pw-footer">
    <div class="pw-footer-inner">
        @include('templates.peshwai.parts.pagadi', ['class' => 'pw-footer-pagadi'])
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="pw-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="pw-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="pw-footer-names">{{ $bride }} <span aria-hidden="true">❖</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="pw-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="pw-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
    @include('templates.peshwai.parts.fort', ['class' => 'pw-fort-footer'])
</footer>
