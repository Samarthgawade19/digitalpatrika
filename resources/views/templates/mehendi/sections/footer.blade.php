<footer class="mh-footer">
    <div class="mh-band mh-band-top" aria-hidden="true"></div>
    @include('templates.mehendi.parts.art', ['art' => 'mandala', 'class' => 'mh-footer-art'])
    <div class="mh-footer-inner">
        @include('templates.mehendi.parts.art', ['art' => 'rosette', 'class' => 'mh-rosette-sm'])
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="mh-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="mh-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="mh-footer-names">{{ $bride }} <span aria-hidden="true">❀</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="mh-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="mh-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
