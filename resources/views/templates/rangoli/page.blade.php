@extends('templates._shared.layout')

@section('body_class', 'tpl-rangoli')

@section('content')
    <main class="rg-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
