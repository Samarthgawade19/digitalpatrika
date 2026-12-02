{{-- Lotus pond strip that tiles to any width; optional $class and $cows (Kamadhenu walking to the centre lotus). --}}
<div class="pw-pond {{ $class ?? '' }}" aria-hidden="true">
    @if ($cows ?? false)
        <div class="pw-herd">
            @foreach ([1, 2, 3] as $n)
                @include('templates.pichwai.parts.art', ['art' => 'cow', 'class' => 'pw-cow pw-cow-l pw-cow-'.$n])
            @endforeach
            @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-herd-lotus'])
            @foreach ([3, 2, 1] as $n)
                @include('templates.pichwai.parts.art', ['art' => 'cow', 'class' => 'pw-cow pw-cow-r pw-cow-'.$n])
            @endforeach
        </div>
    @endif
    <svg class="pw-pond-water" width="100%" height="96" focusable="false"><rect width="100%" height="96" fill="url(#pw-p-pond)"/></svg>
</div>
