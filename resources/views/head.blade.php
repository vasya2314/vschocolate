<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        {{ config('app.name') }}
        @if(isset($title) && $title !== '')
            -
            {{ $title }}
        @endisset
    </title>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta name="theme-color" content="#30201e">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
