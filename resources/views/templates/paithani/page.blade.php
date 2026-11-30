@extends('templates._shared.layout')

@section('body_class', 'tpl-paithani')

@section('content')
    {{-- Silk body + sheen + gold butti (pt-silk) and the zari kath down both edges (body pseudo elements) are pure CSS. --}}
    <div class="pt-silk" aria-hidden="true"></div>
    <main class="pt-page">
        @foreach ($sections as $section)
            @include($section['view'])
        @endforeach
    </main>
@endsection
