@extends('templates._shared.layout')

@section('body_class', 'tpl-rajeshahi')

@section('content')
    {{-- Ornamental dividers between sections are drawn in CSS (.inv-section + .inv-section),
         so sections that render nothing never leave stray dividers. --}}
    @foreach ($sections as $section)
        @include($section['view'])
    @endforeach
@endsection
