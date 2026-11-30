@extends('templates._shared.layout')

@section('body_class', 'tpl-samai')

@section('content')
    {{-- Floating golden bokeh light (decorative, CSS only). --}}
    <div class="sm-bokeh" aria-hidden="true">@for ($i = 0; $i < 12; $i++)<span></span>@endfor</div>
    <main class="sm-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
