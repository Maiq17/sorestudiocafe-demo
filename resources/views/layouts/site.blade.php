<!doctype html>
<html lang="en-MY">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F6EBDD">
    <title>@yield('title', 'SORE Studio Café | Coffee, comfort food & good company in Kulim')</title>
    <meta name="description" content="Meet SORE Studio Café, a fictional independent café in Kulim, Kedah. Explore specialty coffee, matcha, buttery pastries and comfort food in this portfolio demo.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SORE Studio Café — Coffee, comfort food & good company">
    <meta property="og:description" content="A little corner of Kulim for slow sips and good company. A fictional café portfolio demo.">
    <meta property="og:image" content="{{ $staticOrigin ?? '' }}{{ asset('images/hero.webp') }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @isset($staticOrigin)
        <link rel="preload" href="__DISPLAY_FONT__" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="__STYLES__">
        <script type="module" src="__SCRIPT__"></script>
    @else
        <link rel="preload" href="{{ Vite::asset('resources/fonts/lilita-one.woff2') }}" as="font" type="font/woff2" crossorigin>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endisset
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
@include('partials.header')
@yield('content')
@include('partials.footer')
</body>
</html>
