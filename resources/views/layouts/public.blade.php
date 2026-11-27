<!DOCTYPE html>
<html lang="id" data-type="place" data-radius="soft">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Jelajah Cirebon — ruang digital untuk mengenal budaya, kuliner, dan destinasi Cirebon.">
        <meta name="site-kind" content="place">
        <meta name="page-type" content="place">
        <meta name="theme-color" content="#173d36">
        <link rel="icon" href="{{ asset('images/icon.webp') }}" type="image/webp">
        <title>@yield('title', 'Jelajah Cirebon')</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#f5efe5] text-[#173d36] antialiased selection:bg-[#d76642] selection:text-white">
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-[#173d36] focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white">
            Lewati ke konten utama
        </a>

        @include('partials.public.header')

        <main id="konten">
            @yield('content')
        </main>

        @include('partials.public.footer')
    </body>
</html>
