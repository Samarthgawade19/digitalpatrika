@extends('templates._shared.layout')

@section('body_class', 'tpl-phulora')

@section('content')
    @include('templates.phulora.parts.sprite')

    <main class="pf-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
