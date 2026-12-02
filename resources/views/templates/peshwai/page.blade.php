@extends('templates._shared.layout')

@section('body_class', 'tpl-peshwai')

@section('content')
    {{-- Carved teak background with wood grain (pw-wood) is pure CSS. --}}
    <div class="pw-wood" aria-hidden="true"></div>
    <main class="pw-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
