@extends('layouts.public')

@section('title', $article->title . ' — Jelajah Cirebon')

@php
    $heroImage = match (true) {
        blank($article->image) => 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1400&q=85',
        str_starts_with($article->image, 'http://') || str_starts_with($article->image, 'https://') || str_starts_with($article->image, '/') => $article->image,
        default => asset('storage/' . $article->image),
    };
@endphp

@section('content')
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
@endsection
