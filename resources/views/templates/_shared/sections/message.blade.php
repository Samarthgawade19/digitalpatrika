<section class="inv-section inv-s-message reveal" id="message">
    @include('templates._shared.parts.heading')
    <p class="inv-message">{{ $message }}</p>
    @if ($invitation->closing_names_mr)
        <p class="inv-closing-label">{{ __('invitation.with_love') }}</p>
        <p class="inv-closing">{{ $invitation->closing_names_mr }}</p>
    @endif
</section>
