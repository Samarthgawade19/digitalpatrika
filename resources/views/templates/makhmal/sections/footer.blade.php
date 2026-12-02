<footer class="mk-footer">
    @include('templates.makhmal.parts.pearls', ['class' => 'mk-pearls-footer'])
    @include('templates.makhmal.parts.sparkles', ['spots' => [[10, 30, 14, .4], [88, 24, 16, 1.6], [20, 70, 10, 2.2], [84, 64, 12, 1]]])
    <div class="mk-footer-inner">
        @include('templates.makhmal.parts.rose', ['class' => 'mk-rose-footer'])
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="mk-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="mk-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="mk-footer-names">{{ $bride }} <span aria-hidden="true">❦</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="mk-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="mk-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
