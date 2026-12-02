{{-- One piece of henna art from parts/defs. Expects $art (mandala|rosette|paisley|ring), optional $class. --}}
<svg class="mh-art mh-art-{{ $art }} {{ $class ?? '' }}" viewBox="{{ ['mandala' => '0 0 400 400', 'rosette' => '0 0 100 100', 'paisley' => '0 0 64 96', 'ring' => '0 0 300 300'][$art] }}" aria-hidden="true" focusable="false"><use href="#mh-{{ $art }}"/></svg>
