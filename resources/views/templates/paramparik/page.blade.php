@extends('templates._shared.layout')

@section('body_class', 'tpl-paramparik')

@section('content')
    @foreach ($sections as $section)
        @include($section['view'])
    @endforeach

    <p class="pp-scroll-hint" data-scroll-hint aria-hidden="true">👇 {{ __('invitation.scroll_hint') }} 👇</p>
@endsection
