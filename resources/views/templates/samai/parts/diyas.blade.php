{{-- A row of पणत्या on a brass ledge. Optional $count (default 5), $class. --}}
<div class="sm-diyas {{ $class ?? '' }}" aria-hidden="true">
    @for ($d = 0; $d < ($count ?? 5); $d++)
        @include('templates.samai.parts.diya')
    @endfor
</div>
