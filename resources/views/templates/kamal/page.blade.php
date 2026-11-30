@extends('templates._shared.layout')

@section('body_class', 'tpl-kamal')

@section('content')
    @include('templates.kamal.parts.sprite')

    <main class="km-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
