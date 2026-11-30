@extends('templates._shared.layout')

@section('body_class', 'tpl-chandani')

@section('content')
    {{-- Fixed night sky + star field behind every section (pure CSS). --}}
    <div class="ch-night" aria-hidden="true"><span class="ch-stars ch-stars-1"></span><span class="ch-stars ch-stars-2"></span><span class="ch-stars ch-stars-3"></span></div>

    <main class="ch-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
