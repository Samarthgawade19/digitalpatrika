@extends('templates._shared.layout')

@section('body_class', 'tpl-kokan')

@section('content')
    <main class="kk-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
