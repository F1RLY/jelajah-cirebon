@extends('layouts.public')

@section('title', 'Budaya & Tradisi Cirebon — Jelajah Cirebon')

@section('content')
    <!-- Page Hero dengan ornamen khas Cirebon -->
    <x-public.page-hero
        eyebrow="Budaya & Kesenian Cirebon"
        title="Warisan Luhur Caruban Nagari yang Tetap Hidup."
        description="Mengenal keragaman karya cipta, filosofi kehidupan, kerajinan tangan adiluhung, hingga kesenian sakral peninggalan para leluhur Cirebon."
        image="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1000&q=85"
        badge="Warisan Budaya Cirebon"
    />

    <!-- Quick Category Pillars -->
    <section class="border-b border-[#173d36]/10 bg-[#fffaf2] py-8">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[#d76642]"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#173d36]">Kategori Budaya:</span>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <a
                        href="{{ route('public.cultures.index', request()->except('category', 'page')) }}"
                        @class([
                            'rounded-full px-3 py-1.5 transition',
                            'bg-[#173d36] text-[#fffaf2]' => blank(request('category')),
                            'border border-[#173d36]/15 bg-[#f5efe5] text-[#173d36] hover:bg-[#d76642] hover:text-white' => filled(request('category')),
                        ])
                    >
                        Semua ({{ $totalCultures }})
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('public.cultures.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                            @class([
                                'rounded-full px-3 py-1.5 transition',
                                'bg-[#173d36] text-[#fffaf2]' => request('category') === $category->slug,
                                'border border-[#173d36]/15 bg-[#f5efe5] text-[#173d36] hover:bg-[#d76642] hover:text-white' => request('category') !== $category->slug,
                            ])
                        >
                            {{ $category->name }} ({{ $category->cultures_count }})
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Grid Section -->
    <section class="bg-[#f5efe5] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <!-- Filter Bar Component -->
            <x-public.filter-bar
                placeholder="Cari batik, tari topeng, keraton, atau upacara adat..."
                :categories="$categories"
            />

            <!-- Card Grid -->
            @if ($cultures->isNotEmpty())
                @php
                    $resolveCultureImage = static fn (?string $image, string $fallback): string => match (true) {
                        blank($image) => $fallback,
                        str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/') => $image,
                        default => asset('storage/' . $image),
                    };
                @endphp
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cultures as $culture)
                        @php
                            $cultureImage = $resolveCultureImage($culture->image, 'https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1200&q=85');
                            $culturePayload = [
                                'type' => 'culture',
                                'badge' => $culture->category?->name ?? 'Budaya',
                                'eyebrow' => 'Warisan Budaya Cirebon',
                                'title' => $culture->title,
                                'metaDateLabel' => 'Kategori',
                                'metaDate' => $culture->category?->name ?? 'Budaya Tradisi',
                                'metaLocationLabel' => 'Karakter',
                                'metaLocation' => 'Kearifan Lokal',
                                'metaRegionLabel' => 'Wilayah Asal',
                                'metaRegion' => $culture->region ?: 'Cirebon',
                                'excerpt' => $culture->excerpt,
                                'bodyHeading' => 'Pengertian & Makna Budaya',
                                'body' => $culture->description,
                                'image' => $cultureImage,
                            ];
                        @endphp
                        <x-public.content-card
                            :title="$culture->title"
                            :category="$culture->category?->name ?? 'Budaya'"
                            :meta="$culture->region"
                            :description="$culture->excerpt ?: str($culture->description)->limit(140)"
                            :image="$culture->image"
                            fallback-image="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=900&q=85"
                            :href="route('public.cultures.show', $culture->slug)"
                            :detail="$culturePayload"
                            action-label="Pelajari Selengkapnya"
                        />
                    @endforeach
                </div>

                @if ($cultures->hasPages())
                    <div class="mt-12">
                        {{ $cultures->links() }}
                    </div>
                @endif
            @else
                <div class="mt-12 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-12 text-center">
                    <p class="font-serif text-2xl font-bold text-[#173d36]">Belum ada data budaya ditemukan</p>
                    <p class="mt-2 text-sm text-[#4b665f]">Coba ubah kata kunci atau filter kategori/wilayah.</p>
                </div>
            @endif

            <!-- Cultural Quote Banner -->
            <div class="relative isolate mt-16 overflow-hidden rounded-3xl border border-[#173d36]/15 bg-gradient-to-r from-[#173d36] to-[#24574d] p-8 text-[#fffaf2] shadow-xl sm:p-12">
                <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 -z-10 size-72 rotate-12 object-contain opacity-[0.14] mix-blend-screen">
                <div class="grid items-center gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#e8b78f]">Filosofi Caruban Nagari</span>
                        <h3 class="mt-2 font-serif text-2xl font-bold sm:text-3xl leading-snug">
                            "Ingsun Titip Tajug Lan Fakir Miskin"
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#fffaf2]/75">
                            Wasiat luhur Kanjeng Sunan Gunung Jati untuk senantiasa merawat tempat ibadah (nilai spiritualitas) dan memelihara kepedulian sosial terhadap kaum yang lemah.
                        </p>
                    </div>
                    <div class="flex lg:justify-end">
                        <a href="{{ route('public.about') }}" class="inline-flex items-center gap-2 rounded-full bg-[#d76642] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md transition hover:bg-[#c45634]">
                            <span>Pelajari Sejarah Cirebon</span>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
