{{-- Pallu motif: two peacocks facing a lotus. Optional $class. --}}
<div class="pt-pallu {{ $class ?? '' }}" aria-hidden="true">
    @include('templates.paithani.parts.peacock', ['class' => ''])
    @include('templates.paithani.parts.lotus', ['class' => ''])
    @include('templates.paithani.parts.peacock', ['class' => 'pt-peacock-flip'])
</div>
