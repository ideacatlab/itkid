<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TurboCat Starter Kit')</title>
    <meta name="description" content="@yield('meta_description', 'A modern Laravel starter kit powered by Filament, Livewire, and Tailwind CSS.')">
    <meta name="keywords" content="@yield('meta_keywords', 'laravel, filament, livewire, tailwind, starter kit')">

    {{-- Open Graph / Facebook --}}
    <meta property="og:title" content="@yield('title', 'TurboCat Starter Kit')">
    <meta property="og:description" content="@yield('meta_description', 'A modern Laravel starter kit powered by Filament, Livewire, and Tailwind CSS.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('meta_image', asset('images/og-default.jpg'))">

    {{-- Twitter --}}
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:title" content="@yield('title', 'TurboCat Starter Kit')">
    <meta name="twitter:description" content="@yield('meta_description', 'A modern Laravel starter kit powered by Filament, Livewire, and Tailwind CSS.')">
    <meta name="twitter:image" content="@yield('meta_image', asset('images/og-default.jpg'))">

    {{-- Favicons / PWA --}}
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="TurboCat" />
    <link rel="manifest" href="/site.webmanifest" />

    @stack('head')

    {{-- Tracking codes (header) --}}
    @if(!empty($trackingHeadCodes))
        @foreach($trackingHeadCodes as $code)
            {!! $code !!}
        @endforeach
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white">
    @include('partials.navigation')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')

    {{-- Tracking codes (footer) --}}
    @if(!empty($trackingBodyCodes))
        @foreach($trackingBodyCodes as $code)
            {!! $code !!}
        @endforeach
    @endif
</body>
</html>
