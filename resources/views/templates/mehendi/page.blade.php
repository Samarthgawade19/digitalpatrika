@extends('templates._shared.layout')

@section('body_class', 'tpl-mehendi')

@section('content')
    {{-- Henna artwork is defined once (parts/defs) and reused; the paper texture is pure CSS (mh-paper-bg). --}}
    @include('templates.mehendi.parts.defs')
    <main class="mh-page">
        <div class="mh-paper-bg" aria-hidden="true"></div>
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
