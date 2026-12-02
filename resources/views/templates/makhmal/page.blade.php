@extends('templates._shared.layout')

@section('body_class', 'tpl-makhmal')

@section('content')
    @include('templates.makhmal.parts.defs')
    {{-- Crushed velvet, slow sheen and debossed damask are pure CSS on this fixed layer. --}}
    <div class="mk-velvet" aria-hidden="true"></div>
    <main class="mk-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
