@extends('layouts.public')

@section('title', $destination->title . ' — Jelajah Cirebon')

@php
    $resolveImageUrl = static fn (?string $path, string $fallback): string => match (true) {
        blank($path) => $fallback,
        str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/') => $path,
        default => asset('storage/' . $path),
    };

    $heroImage = $resolveImageUrl($destination->image, 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1300&q=85');

    $sliderImages = collect([$heroImage])
        ->merge($destination->images->map(static fn ($item): string => $resolveImageUrl($item->image_path, $heroImage)))
        ->unique()
        ->values();
@endphp

@section('content')
    <section class="bg-[#fffaf2] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <a href="{{ route('public.destinations.index') }}" class="text-sm font-bold text-[#a34b34] hover:text-[#173d36]">Kembali ke destinasi</a>
            <div class="mt-10 grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div class="relative overflow-hidden rounded-[2rem] bg-[#c9a978]" @if ($sliderImages->count() > 1) data-hero-slider @endif>
                    <div class="relative aspect-[4/3] w-full overflow-hidden">
                        @foreach ($sliderImages as $slideImage)
                            <img
                                src="{{ $slideImage }}"
                                alt="{{ $destination->title }} ({{ $loop->iteration }})"
                                data-slider-item
                                class="absolute inset-0 h-full w-full object-cover transition-opacity duration-500 {{ $loop->first ? 'opacity-100' : 'pointer-events-none opacity-0' }}"
                                @if (! $loop->first) loading="lazy" @endif
                            >
                        @endforeach
                    </div>

                    @if ($sliderImages->count() > 1)
                        <button type="button" data-slider-prev aria-label="Foto sebelumnya" class="absolute left-4 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-[#173d36]/80 text-[#fffaf2] shadow-md backdrop-blur transition hover:bg-[#d76642]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" data-slider-next aria-label="Foto berikutnya" class="absolute right-4 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-[#173d36]/80 text-[#fffaf2] shadow-md backdrop-blur transition hover:bg-[#d76642]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m9 18 6-6-6-6"/></svg>
                        </button>
                        <div class="absolute bottom-4 left-1/2 z-10 flex -translate-x-1/2 items-center gap-2 rounded-full bg-[#173d36]/75 px-3 py-1.5 backdrop-blur">
                            @foreach ($sliderImages as $slideImage)
                                <button
                                    type="button"
                                    data-slider-dot="{{ $loop->index }}"
                                    aria-label="Lihat foto {{ $loop->iteration }}"
                                    class="h-2 cursor-pointer rounded-full transition-all {{ $loop->first ? 'w-5 bg-[#e8b78f]' : 'w-2 bg-white/50 hover:bg-white/80' }}"
                                ></button>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                        {{ $destination->category?->name ?? 'Destinasi' }}
                        @if ($destination->region)
                            &middot; {{ $destination->region }}
                        @endif
                    </p>
                    <h1 class="mt-5 font-serif text-5xl leading-tight text-[#173d36]">{{ $destination->title }}</h1>
                    @if ($destination->excerpt)
                        <p class="mt-7 text-lg leading-8 text-[#4b665f]">{{ $destination->excerpt }}</p>
                    @endif
                    <div class="mt-10 grid grid-cols-2 gap-5 border-t border-[#173d36]/10 pt-6 text-sm">
                        <div>
                            <p class="text-[#4b665f]">Jenis wisata</p>
                            <p class="mt-1 font-bold">{{ $destination->category?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[#4b665f]">Wilayah</p>
                            <p class="mt-1 font-bold">{{ $destination->region ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f5efe5] py-20 sm:py-28">
        <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1fr_0.7fr] lg:px-10">
            <div>
                <h2 class="font-serif text-3xl text-[#173d36]">Tentang destinasi &amp; rencana kunjungan</h2>
                <div class="mt-5 space-y-4 text-lg leading-8 text-[#4b665f]">
                    {!! nl2br(e($destination->description)) !!}
                </div>

                @if ($destination->facilities)
                    @php
                        $rawFacilities = preg_replace('/\s*,?\s+dan\s+/iu', ', ', trim((string) $destination->facilities));
                        $facilityItems = array_values(array_filter(array_map(
                            static fn (string $item): string => trim($item, " \t\n\r\0\x0B."),
                            preg_split('/[\r\n,;]+/', $rawFacilities) ?: [],
                        )));
                    @endphp
                    <div class="mt-8 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">Fasilitas</p>
                        <ul class="mt-3 divide-y divide-[#173d36]/10">
                            @foreach ($facilityItems as $facility)
                                <li class="py-2.5 text-sm leading-6 text-[#4b665f] first:pt-1 last:pb-1">
                                    {{ ucfirst($facility) }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">Informasi lokasi</p>
                    <p class="mt-4 font-serif text-2xl text-[#173d36]">{{ $destination->region ?: 'Cirebon' }}</p>
                    <p class="mt-2 text-sm leading-6 text-[#4b665f]">
                        {{ $destination->address ?: 'Detail alamat belum dilengkapi oleh pengelola.' }}
                    </p>

                    @if ($destination->opening_hours)
                        <div class="mt-5 border-t border-[#173d36]/10 pt-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#5a7870]">Jam Operasional</p>
                            <p class="mt-1 text-sm text-[#173d36]">{{ $destination->opening_hours }}</p>
                        </div>
                    @endif

                    @if ($destination->ticket_info)
                        <div class="mt-4 border-t border-[#173d36]/10 pt-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#5a7870]">Informasi Tiket</p>
                            <p class="mt-1 text-sm text-[#173d36]">{{ $destination->ticket_info }}</p>
                        </div>
                    @endif

                    @php
                        $mapsTarget = ($destination->latitude && $destination->longitude)
                            ? $destination->latitude . ',' . $destination->longitude
                            : ($destination->address ?: $destination->title . ', Cirebon');
                        $mapsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($mapsTarget) . '&travelmode=driving';
                    @endphp
                    <div class="mt-5">
                        <a
                            href="{{ $mapsUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-maps-navigate
                            data-maps-destination="{{ $mapsTarget }}"
                            class="inline-flex items-center gap-2 rounded-full bg-[#173d36] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#fffaf2] transition hover:bg-[#d76642]"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span data-maps-label>Arahkan ke Google Maps</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($galleryImages->total() > 0)
        <section id="galeri" class="bg-[#fffaf2] py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#a34b34]">Galeri Destinasi</p>
                        <h2 class="mt-2 font-serif text-3xl text-[#173d36]">Potret {{ $destination->title }}</h2>
                    </div>
                    <p class="text-xs font-semibold text-[#5a7870]">
                        Menampilkan {{ $galleryImages->firstItem() }}–{{ $galleryImages->lastItem() }} dari {{ $galleryImages->total() }} foto
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-6">
                    @foreach ($galleryImages as $galleryImage)
                        @php
                            $galleryUrl = $resolveImageUrl($galleryImage->image_path, $heroImage);
                        @endphp
                        <button
                            type="button"
                            data-gallery-lightbox="{{ $galleryUrl }}"
                            data-gallery-caption="{{ $galleryImage->caption ?: $destination->title }}"
                            class="group relative aspect-[4/3] cursor-pointer overflow-hidden rounded-2xl border border-[#173d36]/10 bg-[#f5efe5] text-left shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <img
                                src="{{ $galleryUrl }}"
                                alt="{{ $galleryImage->caption ?: $destination->title }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                        </button>
                    @endforeach
                </div>

                @if ($galleryImages->hasPages())
                    <div class="mt-10">
                        {{ $galleryImages->links() }}
                    </div>
                @endif
            </div>
        </section>

        <!-- Lightbox Preview Galeri -->
        <div id="gallery-lightbox-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
            <div data-gallery-lightbox-close class="fixed inset-0 bg-[#0e2521]/85 backdrop-blur-sm"></div>
            <div class="relative z-10 max-h-[90vh] max-w-4xl overflow-hidden rounded-3xl bg-[#fffaf2] p-3 shadow-2xl">
                <button type="button" data-gallery-lightbox-close aria-label="Tutup foto" class="absolute right-5 top-5 z-10 inline-flex size-9 cursor-pointer items-center justify-center rounded-full bg-[#173d36]/85 text-white transition hover:bg-[#d76642]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
                <img id="gallery-lightbox-image" src="" alt="" class="max-h-[78vh] w-full rounded-2xl object-contain bg-[#0e2521]">
                <p id="gallery-lightbox-caption" class="px-3 py-2.5 text-center text-xs font-semibold text-[#173d36]"></p>
            </div>
        </div>
    @endif
@endsection
