@extends('layouts.public')

@section('title', 'Destinasi Wisata — Jelajah Cirebon')

@section('content')
    <x-public.page-hero
        eyebrow="Pariwisata Cirebon"
        title="Temukan tempat untuk singgah dan pulang membawa cerita."
        description="Dari ruang sejarah keraton hingga sudut pesisir yang hangat, pilih perjalananmu di Kota dan Kabupaten Cirebon."
        image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1000&q=85"
        badge="Destinasi Wisata Cirebon"
    />

    <!-- Quick Category Pillars -->
    <section class="border-b border-[#173d36]/10 bg-[#fffaf2] py-8">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[#d76642]"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#173d36]">Kategori Wisata:</span>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <a
                        href="{{ route('public.destinations.index', request()->except('category', 'page')) }}"
                        @class([
                            'rounded-full px-3 py-1.5 transition',
                            'bg-[#173d36] text-[#fffaf2]' => blank(request('category')),
                            'border border-[#173d36]/15 bg-[#f5efe5] text-[#173d36] hover:bg-[#d76642] hover:text-white' => filled(request('category')),
                        ])
                    >
                        Semua ({{ $totalDestinations }})
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('public.destinations.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                            @class([
                                'rounded-full px-3 py-1.5 transition',
                                'bg-[#173d36] text-[#fffaf2]' => request('category') === $category->slug,
                                'border border-[#173d36]/15 bg-[#f5efe5] text-[#173d36] hover:bg-[#d76642] hover:text-white' => request('category') !== $category->slug,
                            ])
                        >
                            {{ $category->name }} ({{ $category->destinations_count }})
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f5efe5] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <x-public.filter-bar placeholder="Cari destinasi wisata, keraton, atau pantai..." :categories="$categories" />

            @if ($destinations->isNotEmpty())
                @php
                    $resolveDestinationImage = static fn (?string $image, string $fallback): string => match (true) {
                        blank($image) => $fallback,
                        str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/') => $image,
                        default => asset('storage/' . $image),
                    };
                @endphp
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($destinations as $destination)
                        @php
                            $destinationImage = $resolveDestinationImage($destination->image, 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1200&q=85');
                            $mapsUrl = ($destination->latitude && $destination->longitude)
                                ? 'https://www.google.com/maps/search/?api=1&query=' . $destination->latitude . ',' . $destination->longitude
                                : null;
                            $destinationPayload = [
                                'type' => 'destination',
                                'badge' => $destination->category?->name ?? 'Wisata',
                                'eyebrow' => 'Destinasi Wisata Cirebon',
                                'title' => $destination->title,
                                'metaDateLabel' => 'Jenis Wisata',
                                'metaDate' => $destination->category?->name ?? 'Destinasi',
                                'metaLocationLabel' => 'Wilayah',
                                'metaLocation' => $destination->region ?: 'Cirebon',
                                'metaRegionLabel' => 'Status Kunjungan',
                                'metaRegion' => 'Terbuka untuk Pengunjung',
                                'excerpt' => $destination->excerpt,
                                'bodyHeading' => 'Tentang Destinasi & Rencana Kunjungan',
                                'body' => $destination->description,
                                'openingHours' => $destination->opening_hours,
                                'ticketInfo' => $destination->ticket_info,
                                'address' => $destination->address,
                                'facilities' => $destination->facilities,
                                'mapsUrl' => $mapsUrl,
                                'image' => $destinationImage,
                            ];
                        @endphp
                        <x-public.content-card
                            :title="$destination->title"
                            :category="$destination->category?->name ?? 'Wisata'"
                            :meta="$destination->region"
                            :description="$destination->excerpt ?: str($destination->description)->limit(140)"
                            :image="$destination->image"
                            fallback-image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=900&q=85"
                            :href="route('public.destinations.show', $destination->slug)"
                            :detail="$destinationPayload"
                            action-label="Lihat Detail Tempat"
                        />
                    @endforeach
                </div>

                @if ($destinations->hasPages())
                    <div class="mt-12">
                        {{ $destinations->links() }}
                    </div>
                @endif
            @else
                <div class="mt-12 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-12 text-center">
                    <p class="font-serif text-2xl font-bold text-[#173d36]">Belum ada destinasi ditemukan</p>
                    <p class="mt-2 text-sm text-[#4b665f]">Coba ubah kata kunci atau filter kategori/wilayah.</p>
                </div>
            @endif

            <!-- Thematic Destination Banner -->
            <div class="relative isolate mt-16 overflow-hidden rounded-3xl border border-[#173d36]/15 bg-gradient-to-r from-[#173d36] to-[#24574d] p-8 text-[#fffaf2] shadow-xl sm:p-12">
                <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 -z-10 size-72 rotate-12 object-contain opacity-[0.14] mix-blend-screen">
                <div class="grid items-center gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#e8b78f]">Rencana Perjalanan</span>
                        <h3 class="mt-2 font-serif text-2xl font-bold leading-snug sm:text-3xl">
                            Lengkapi Kunjunganmu dengan Kuliner Khas Pesisir
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#fffaf2]/75">
                            Setelah menyusuri situs bersejarah keraton dan wisata religi, jangan lewatkan sajian legendaris Cirebon yang ada di sekitarnya.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 lg:justify-end">
                        <a href="{{ route('public.culinary.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#d76642] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md transition hover:bg-[#c45634]">
                            <span>Jelajahi Kuliner</span>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                        <a href="{{ route('public.articles.agenda') }}" class="inline-flex items-center gap-2 rounded-full border border-[#fffaf2]/30 px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#fffaf2] transition hover:border-[#e8b78f] hover:text-[#e8b78f]">
                            <span>Cek Agenda Acara</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
