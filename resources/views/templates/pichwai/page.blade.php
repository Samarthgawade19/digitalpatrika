@extends('templates._shared.layout')

@section('body_class', 'tpl-pichwai')

@section('content')
    {{-- Painted cloth ground (pw-cloth) is pure CSS; the reusable Pichwai art is defined once below. --}}
    @include('templates.pichwai.parts.defs')
    <main class="pw-page">
        <div class="pw-cloth" aria-hidden="true"></div>
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
