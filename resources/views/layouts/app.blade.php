@php
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle !== ''
        ? $pageTitle.' | '.$site->name()
        : $site->name().' | IT Support, Web, Mobile & Automation Solutions';
    $pageDescription = trim($__env->yieldContent('description')) ?: $site->description();
    $robots = trim($__env->yieldContent('robots')) ?: 'index,follow';
    $canonical = $site->canonical();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="theme-color" content="{{ request()->routeIs('home') ? '#080808' : '#0A1628' }}">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site->name() }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:image" content="{{ asset('logo.jpeg') }}">
    <meta property="og:image:alt" content="deciphermojoint logo">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:image" content="{{ asset('logo.jpeg') }}">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">

    <link rel="icon" href="{{ asset('logo.jpeg') }}" type="image/jpeg">
    <link rel="apple-touch-icon" href="{{ asset('logo.jpeg') }}">

    @if (request()->routeIs('home'))
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endif

    <link rel="preload" href="{{ asset('fonts/manrope-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/figtree-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ $site->asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ $site->asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ $site->asset('css/sections.css') }}">
    <link rel="stylesheet" href="{{ $site->asset('css/forms.css') }}">

    <script type="application/ld+json">{!! json_encode($site->organizationSchema(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @stack('head')
</head>
<body data-page="@yield('page', 'default')">
    <a href="#main" class="skip-link">Skip to main content</a>

    <x-layout.navbar />

    <main id="main">
        @yield('content')
    </main>

    <x-layout.footer />
    <x-layout.whatsapp-button />

    <script src="{{ $site->asset('js/app.js') }}" defer></script>
</body>
</html>
