@extends('templates._shared.layout')

@section('body_class', 'tpl-adhunik')

@section('content')
    <main class="ad-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
