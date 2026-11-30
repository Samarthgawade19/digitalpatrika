<footer class="pt-footer">
    <div class="pt-zari pt-zari-top" aria-hidden="true"></div>
    <div class="pt-footer-inner">
        @include('templates.paithani.parts.pallu', ['class' => 'pt-pallu-footer'])
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="pt-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="pt-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="pt-footer-names">{{ $bride }} <span aria-hidden="true">❀</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="pt-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="pt-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
