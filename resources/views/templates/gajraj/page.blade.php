@extends('templates._shared.layout')

@section('body_class', 'tpl-gajraj')

@section('content')
    {{-- Velvet shamiana background with gold damask (gj-velvet) is pure CSS. --}}
    <div class="gj-velvet" aria-hidden="true"></div>
    <main class="gj-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
