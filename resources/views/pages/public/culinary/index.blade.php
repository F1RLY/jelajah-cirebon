@extends('layouts.public')

@section('title', 'Kuliner Khas Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero
        eyebrow="Rasa Lokal"
        title="Mengenal Cirebon lewat hidangan di atas meja."
        description="Temukan ragam makanan, racikan rempah, dan minuman khas pesisir yang membuat perjalanan ke Cirebon terasa lengkap."
        image="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1000&q=85"
        badge="Kuliner Khas Cirebon"
    />

    <!-- Quick Category Pillars -->
    <section class="border-b border-[#173d36]/10 bg-[#fffaf2] py-8">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[#d76642]"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#173d36]">Kategori Kuliner:</span>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <a
                        href="{{ route('public.culinary.index', request()->except('category', 'page')) }}"
                        @class([
                            'rounded-full px-3 py-1.5 transition',
                            'bg-[#173d36] text-[#fffaf2]' => blank(request('category')),
                            'border border-[#173d36]/15 bg-[#f5efe5] text-[#173d36] hover:bg-[#d76642] hover:text-white' => filled(request('category')),
                        ])
                    >
                        Semua ({{ $totalCulinaries }})
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('public.culinary.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                            @class([
                                'rounded-full px-3 py-1.5 transition',
                                'bg-[#173d36] text-[#fffaf2]' => request('category') === $category->slug,
                                'border border-[#173d36]/15 bg-[#f5efe5] text-[#173d36] hover:bg-[#d76642] hover:text-white' => request('category') !== $category->slug,
                            ])
                        >
                            {{ $category->name }} ({{ $category->culinary_count }})
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f5efe5] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <x-public.filter-bar placeholder="Cari empal gentong, nasi jamblang, tahu gejrot..." :categories="$categories" />

            @if ($culinaries->isNotEmpty())
                @php
                    $resolveCulinaryImage = static fn (?string $image, string $fallback): string => match (true) {
                        blank($image) => $fallback,
                        str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/') => $image,
                        default => asset('storage/' . $image),
                    };
                @endphp
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($culinaries as $culinary)
                        @php
                            $culinaryImage = $resolveCulinaryImage($culinary->image, 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1200&q=85');
                            $culinaryPayload = [
                                'type' => 'culinary',
                                'badge' => $culinary->category?->name ?? 'Kuliner',
                                'eyebrow' => 'Gastronomi Khas Cirebon',
                                'title' => $culinary->title,
                                'metaDateLabel' => 'Kategori',
                                'metaDate' => $culinary->category?->name ?? 'Kuliner Khas',
                                'metaLocationLabel' => 'Karakter Rasa',
                                'metaLocation' => 'Warisan Kuliner Pesisir',
                                'metaRegionLabel' => 'Wilayah Asal',
                                'metaRegion' => $culinary->region ?: 'Cirebon',
                                'excerpt' => $culinary->excerpt,
                                'bodyHeading' => 'Pengertian, Cita Rasa & Penyajian',
                                'body' => $culinary->description,
                                'image' => $culinaryImage,
                            ];
                        @endphp
                        <x-public.content-card
                            :title="$culinary->title"
                            :category="$culinary->category?->name ?? 'Kuliner'"
                            :meta="$culinary->region"
                            :description="$culinary->excerpt ?: str($culinary->description)->limit(140)"
                            :image="$culinary->image"
                            fallback-image="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=85"
                            :detail="$culinaryPayload"
                            action-label="Lihat Detail Kuliner"
                        />
                    @endforeach
                </div>

                @if ($culinaries->hasPages())
                    <div class="mt-12">
                        {{ $culinaries->links() }}
                    </div>
                @endif
            @else
                <div class="mt-12 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-12 text-center">
                    <p class="font-serif text-2xl font-bold text-[#173d36]">Belum ada kuliner ditemukan</p>
                    <p class="mt-2 text-sm text-[#4b665f]">Coba ubah kata kunci atau filter kategori/wilayah.</p>
                </div>
            @endif

            <!-- Thematic Culinary Banner -->
            <div class="relative isolate mt-16 overflow-hidden rounded-3xl border border-[#173d36]/15 bg-gradient-to-r from-[#173d36] to-[#24574d] p-8 text-[#fffaf2] shadow-xl sm:p-12">
                <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 -z-10 size-72 rotate-12 object-contain opacity-[0.14] mix-blend-screen">
                <div class="grid items-center gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#e8b78f]">Dapur Caruban</span>
                        <h3 class="mt-2 font-serif text-2xl font-bold leading-snug sm:text-3xl">
                            "Makan Adalah Cara Paling Hangat Mengenal Cirebon"
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#fffaf2]/75">
                            Setiap suapan menyimpan pertemuan budaya: racikan rempah Nusantara, teknik masak tradisional kayu asam, hingga penyajian khas daun jati.
                        </p>
                    </div>
                    <div class="flex lg:justify-end">
                        <a href="{{ route('public.destinations.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#d76642] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md transition hover:bg-[#c45634]">
                            <span>Lihat Destinasi Wisata</span>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
