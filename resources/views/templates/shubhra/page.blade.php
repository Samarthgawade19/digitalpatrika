@extends('templates._shared.layout')

@section('body_class', 'tpl-shubhra')

@section('content')
    @php
        // Shared by hero + muhurat: "शुक्रवार, २९ जानेवारी २०२७" → weekday, day, month, year.
        // Any other format falls back to the full string ($sbDate['split'] = false).
        $sbFirst = fn ($s) => \App\Support\Initial::of($s);
        [$sbWeekday, $sbRest] = $weddingDate && str_contains($weddingDate, ', ') ? explode(', ', $weddingDate, 2) : [null, (string) $weddingDate];
        $sbBits = preg_split('/\s+/u', trim($sbRest));
        $sbDate = ['split' => count($sbBits) === 3, 'weekday' => $sbWeekday, 'day' => $sbBits[0] ?? '', 'month' => $sbBits[1] ?? '', 'year' => $sbBits[2] ?? ''];
    @endphp
    <main class="sb-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
