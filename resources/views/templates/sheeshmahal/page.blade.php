@extends('templates._shared.layout')

@section('body_class', 'tpl-sheeshmahal')

@section('content')
    @include('templates.sheeshmahal.parts.defs')
    {{-- The mirror-mosaic wall: two sets of mirror pieces that glint in turn, plus a travelling reflection (pure CSS). --}}
    <div class="shm-wall" aria-hidden="true">
        <div class="shm-mosaic shm-mosaic-a"><i></i></div>
        <div class="shm-mosaic shm-mosaic-b"><i></i></div>
    </div>
    <main class="shm-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
