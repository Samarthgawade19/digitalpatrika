<section class="inv-section ch-panel inv-s-message reveal" id="message">
    @include('templates.chandani.parts.crescent', ['class' => 'ch-panel-moon'])
    @include('templates._shared.parts.heading')
    <p class="inv-message">{{ $message }}</p>
    @if ($invitation->closing_names_mr)
        <p class="inv-closing-label">{{ __('invitation.with_love') }}</p>
        <p class="inv-closing">{{ $invitation->closing_names_mr }}</p>
    @endif
</section>
