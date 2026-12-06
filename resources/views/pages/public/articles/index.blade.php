@extends('layouts.public')

@section('title', 'Berita Cirebon — Jelajah Cirebon')

@php
    $resolveMedia = static fn (?string $image, string $fallback): string => match (true) {
        blank($image) => $fallback,
        str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/') => $image,
        default => asset('storage/' . $image),
    };
@endphp

@section('content')
    <x-public.page-hero
        eyebrow="Berita dan Cerita"
        title="Kabar terbaru dari ruang budaya Cirebon."
        description="Baca artikel, kabar pelestarian, dan cerita perjalanan yang membuat Cirebon terus bergerak."
        image="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=1000&q=85"
        badge="Warta Caruban Nagari"
    />

    <section class="bg-[#f5efe5] py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <x-public.filter-bar placeholder="Cari berita atau artikel..." :show-region="false" />

            @if ($articles->isNotEmpty())
                <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $article)
                        <x-public.content-card
                            :title="$article->title"
                            category="Berita"
                            :meta="$article->published_at?->translatedFormat('d M Y') ?? 'Terbaru'"
                            :description="$article->excerpt ?: str($article->content)->limit(140)"
                            :image="$article->image"
                            fallback-image="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=900&q=85"
                            :href="route('public.articles.show', $article->slug)"
                            action-label="Baca Selengkapnya"
                        />
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    <div class="mt-12">
                        {{ $articles->links() }}
                    </div>
                @endif
            @else
                <div class="mt-12 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-12 text-center">
                    <p class="font-serif text-2xl font-bold text-[#173d36]">Belum ada berita ditemukan</p>
                    <p class="mt-2 text-sm text-[#4b665f]">Coba ubah kata kunci pencarian.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
