@extends('templates._shared.layout')

@section('body_class', 'tpl-mangal')

@section('content')
    @include('templates.mangal.parts.defs')
    <main class="mg-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
