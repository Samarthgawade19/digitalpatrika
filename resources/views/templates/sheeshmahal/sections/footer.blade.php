<footer class="shm-footer">
    <div class="shm-lanterns shm-lanterns-footer" aria-hidden="true">
        @include('templates.sheeshmahal.parts.lantern', ['len' => 20, 'class' => 'shm-lantern-1', 'delay' => -.6])
        @include('templates.sheeshmahal.parts.lantern', ['len' => 20, 'class' => 'shm-lantern-4', 'delay' => -2])
    </div>
    @include('templates.sheeshmahal.parts.sparkles', ['spots' => [[12, 62, 16, .4], [88, 58, 20, 1.5], [26, 88, 12, 2.3], [74, 86, 14, 1]]])
    <div class="shm-footer-inner">
        @include('templates.sheeshmahal.parts.crown', ['class' => 'shm-crown-footer'])
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="shm-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="shm-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="shm-footer-names">{{ $bride }} <span aria-hidden="true">✦</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="shm-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="shm-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
