<footer class="mg-footer">
    @include('templates.mangal.parts.toran')
    <div class="mg-footer-inner">
        @include('templates.mangal.parts.kalash', ['class' => 'mg-footer-kalash'])
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="mg-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="mg-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="mg-footer-names">{{ $bride }} <span aria-hidden="true">❀</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="mg-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="mg-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
