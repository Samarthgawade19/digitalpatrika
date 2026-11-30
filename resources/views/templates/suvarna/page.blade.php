@extends('templates._shared.layout')

@section('body_class', 'tpl-suvarna')

@section('content')
    <main class="sv-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
