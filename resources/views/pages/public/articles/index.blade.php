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
                        @php
                            $articleImage = $resolveMedia($article->image, 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=900&q=85');
                            $publishedLabel = $article->published_at?->translatedFormat('d M Y') ?? 'Terbaru';
                            $articlePayload = [
                                'type' => 'article',
                                'badge' => 'Berita & Cerita',
                                'eyebrow' => 'Warta Caruban Nagari',
                                'title' => $article->title,
                                'metaDateLabel' => 'Tanggal Terbit',
                                'metaDate' => $article->published_at?->translatedFormat('d F Y') ?? '-',
                                'metaLocationLabel' => 'Rubrik',
                                'metaLocation' => 'Budaya & Wisata',
                                'metaRegionLabel' => 'Wilayah',
                                'metaRegion' => 'Cirebon',
                                'excerpt' => $article->excerpt,
                                'bodyHeading' => 'Isi Berita Lengkap',
                                'body' => $article->content,
                                'image' => $articleImage,
                                'url' => route('public.articles.show', $article->slug),
                                'urlLabel' => 'Buka Tautan Artikel',
                            ];
                        @endphp
                        <button
                            type="button"
                            data-detail-trigger
                            data-detail="{{ json_encode($articlePayload) }}"
                            class="group flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] text-left shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#d76642]/40 hover:shadow-xl hover:shadow-[#173d36]/10"
                        >
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#c9a978]">
                                <img src="{{ $articleImage }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/50 via-transparent to-transparent"></div>

                                <div class="absolute top-3 left-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#173d36]/90 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#e8b78f] shadow-sm backdrop-blur">
                                        Berita
                                    </span>
                                </div>

                                <div class="absolute bottom-3 left-3">
                                    <span class="inline-flex items-center gap-1 rounded-md bg-[#fffaf2]/90 px-2.5 py-0.5 text-[11px] font-semibold text-[#173d36] backdrop-blur">
                                        <svg class="size-3 text-[#d76642]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                        {{ $publishedLabel }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <h2 class="line-clamp-2 font-serif text-2xl font-bold text-[#173d36] transition group-hover:text-[#d76642]">
                                        {{ $article->title }}
                                    </h2>
                                    <p class="mt-2.5 line-clamp-2 text-sm leading-relaxed text-[#4b665f]">
                                        {{ $article->excerpt ?: str($article->content)->limit(140) }}
                                    </p>
                                </div>

                                <div class="mt-5 flex items-center justify-between border-t border-[#173d36]/10 pt-4 text-xs font-bold uppercase tracking-wider text-[#d76642] transition group-hover:text-[#a34b34]">
                                    <span>Baca Selengkapnya</span>
                                    <span class="flex size-7 items-center justify-center rounded-full bg-[#d76642]/10 transition-transform duration-200 group-hover:translate-x-1 group-hover:bg-[#d76642] group-hover:text-white">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                    </span>
                                </div>
                            </div>
                        </button>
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
