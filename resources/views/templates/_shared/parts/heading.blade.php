{{-- Section heading. Expects $section (type/heading); optional $class --}}
<h2 class="inv-heading {{ $class ?? '' }}">{{ $section['heading'] ?: __('invitation.headings.'.$section['type']->value) }}</h2>
