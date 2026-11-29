@props(['title' => null])
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title.' | ' : '' }}{{ __('app.brand') }}</title>
<link rel="stylesheet" href="{{ \App\Support\Fonts::url(\App\Support\Fonts::APP_QUERIES[0]) }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])
