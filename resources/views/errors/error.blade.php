@php
    $statusCode ??= 500;
    $statusText ??= 'Server Error';
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#173d36">
        <link rel="icon" href="{{ asset('images/icon.webp') }}" type="image/webp">
        <title>{{ $statusCode }} {{ $statusText }} — Jelajah Cirebon</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen overflow-x-hidden bg-[#f5efe5] text-[#173d36] antialiased">
        <main class="relative isolate flex min-h-screen items-center overflow-hidden px-5 py-16 sm:px-8 lg:px-10">
            <div class="pointer-events-none absolute -right-36 -top-36 -z-10 size-[32rem] rounded-full bg-[#d76642]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-48 -left-36 -z-10 size-[30rem] rounded-full bg-[#173d36]/10 blur-3xl"></div>

            <div class="mx-auto w-full max-w-3xl text-center">
                <a href="{{ route('public.home') }}" class="group inline-flex items-center gap-3" aria-label="Kembali ke beranda Jelajah Cirebon">
                    <span class="flex size-12 items-center justify-center overflow-hidden rounded-full border border-[#d76642]/30 bg-[#fffaf2] shadow-sm transition group-hover:scale-105" aria-hidden="true">
                        <img src="{{ asset('images/icon.webp') }}" alt="" class="size-full object-cover">
                    </span>
                    <span class="text-left">
                        <span class="block font-serif text-xl font-bold">Jelajah</span>
                        <span class="block text-[10px] font-bold uppercase tracking-[0.3em] text-[#a34b34]">Cirebon</span>
                    </span>
                </a>

                <p class="mt-20 text-sm font-bold uppercase tracking-[0.24em] text-[#a34b34]">{{ $statusText }}</p>
                <p class="mt-4 font-serif text-8xl font-bold leading-none tracking-[-0.06em] text-[#173d36] sm:text-9xl">{{ $statusCode }}</p>
                <p class="mx-auto mt-6 max-w-md text-lg leading-8 text-[#4b665f]">{{ $statusText }}</p>

                <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('public.home') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#d76642] px-6 py-3 text-sm font-bold text-[#fffaf2] transition hover:-translate-y-0.5 hover:bg-[#bd5738] focus:outline-none focus:ring-2 focus:ring-[#173d36] focus:ring-offset-2 focus:ring-offset-[#f5efe5]">Kembali ke beranda</a>
                    <a href="{{ route('public.destinations.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-[#173d36]/20 px-6 py-3 text-sm font-bold text-[#173d36] transition hover:-translate-y-0.5 hover:border-[#d76642] hover:text-[#a34b34] focus:outline-none focus:ring-2 focus:ring-[#d76642] focus:ring-offset-2 focus:ring-offset-[#f5efe5]">Jelajahi destinasi</a>
                </div>
            </div>
        </main>
    </body>
</html>
