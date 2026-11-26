{{-- Paramparik shows relatives inside the couple section; render the separate block only if that section is off. --}}
@unless ($hasSection(\App\Enums\SectionType::Couple))
    @include('templates._shared.sections.family')
@endunless
