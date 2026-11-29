{{--
    Fallback template, used when an invitation's template has no folder
    (e.g. a template row added by an admin before its design exists).
    It uses the shared layout and shared sections, so every feature still works.
--}}
@extends('templates._shared.layout')

@section('body_class', 'tpl-base')

@section('content')
    @foreach ($sections as $section)
        @include($section['view'])
    @endforeach
@endsection
