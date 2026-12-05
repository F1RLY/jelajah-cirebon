@extends('layouts.public')

@php
    $isEvent = isset($event);
    $item = $isEvent ? $event : $article;
    $fallbackImage = $isEvent
        ? 'https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=1300&q=85'
        : 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1400&q=85';
    $heroImage = match (true) {
        blank($item->image) => $fallbackImage,
        str_starts_with($item->image, 'http://') || str_starts_with($item->image, 'https://') || str_starts_with($item->image, '/') => $item->image,
        default => asset('storage/' . $item->image),
    };
@endphp

@section('title', $item->title . ' — Jelajah Cirebon')

@section('content')
    @if ($isEvent)
        <section class="bg-[#fffaf2] py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                <a href="{{ route('public.articles.agenda') }}" class="text-sm font-bold text-[#a34b34] hover:text-[#173d36]">Kembali ke agenda</a>
                <div class="mt-10 grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                    <div class="overflow-hidden rounded-[2rem] bg-[#c9a978]">
                        <img src="{{ $heroImage }}" alt="{{ $event->title }}" class="aspect-[4/3] h-full w-full object-cover">
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                            Agenda &amp; Perayaan
                            @if ($event->region)
                                &middot; {{ $event->region }}
                            @endif
                        </p>
                        <h1 class="mt-5 font-serif text-5xl leading-tight text-[#173d36]">{{ $event->title }}</h1>
                        <div class="mt-10 grid grid-cols-2 gap-5 border-t border-[#173d36]/10 pt-6 text-sm">
                            <div>
                                <p class="text-[#4b665f]">Tanggal &amp; Waktu</p>
                                <p class="mt-1 font-bold">{{ $event->event_date->translatedFormat('l, d F Y · H:i') }} WIB</p>
                            </div>
                            <div>
                                <p class="text-[#4b665f]">Wilayah</p>
                                <p class="mt-1 font-bold">{{ $event->region ?: 'Cirebon' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-[#f5efe5] py-20 sm:py-28">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1fr_0.7fr] lg:px-10">
                <div>
                    <h2 class="font-serif text-3xl text-[#173d36]">Pengertian &amp; rangkaian acara</h2>
                    <div class="mt-5 space-y-4 text-lg leading-8 text-[#4b665f]">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">Informasi pelaksanaan</p>
                        <p class="mt-4 font-serif text-2xl text-[#173d36]">{{ $event->location ?: ($event->region ?: 'Cirebon') }}</p>
                        <div class="mt-5 border-t border-[#173d36]/10 pt-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#5a7870]">Jadwal</p>
                            <p class="mt-1 text-sm text-[#173d36]">{{ $event->event_date->translatedFormat('d F Y, H:i') }} WIB</p>
                        </div>
                        <div class="mt-4 border-t border-[#173d36]/10 pt-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#5a7870]">Wilayah</p>
                            <p class="mt-1 text-sm text-[#173d36]">{{ $event->region ?: 'Cirebon' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        <article class="bg-[#fffaf2]">
            <div class="mx-auto max-w-4xl px-5 py-16 sm:px-8 sm:py-24">
                <a href="{{ route('public.articles.index') }}" class="text-sm font-bold text-[#a34b34] hover:text-[#173d36]">Kembali ke berita</a>
                <p class="mt-12 text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                    Berita &amp; Cerita
                    @if ($article->published_at)
                        &middot; {{ $article->published_at->translatedFormat('d F Y') }}
                    @endif
                </p>
                <h1 class="mt-5 font-serif text-5xl leading-tight tracking-[-0.04em] text-[#173d36] sm:text-6xl">{{ $article->title }}</h1>
                @if ($article->excerpt)
                    <p class="mt-7 max-w-2xl text-lg leading-8 text-[#4b665f]">{{ $article->excerpt }}</p>
                @endif
                <div class="mt-12 overflow-hidden rounded-[2rem] bg-[#c9a978]">
                    <img src="{{ $heroImage }}" alt="{{ $article->title }}" class="aspect-[16/9] w-full object-cover">
                </div>
                <div class="prose prose-lg mt-12 max-w-none space-y-5 text-[#4b665f]">
                    {!! nl2br(e($article->content)) !!}
                </div>
            </div>
        </article>
    @endif
@endsection
