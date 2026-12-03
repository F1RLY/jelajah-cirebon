@extends('layouts.public')

@section('title', $destination->title . ' — Jelajah Cirebon')

@php
    $heroImage = match (true) {
        blank($destination->image) => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1300&q=85',
        str_starts_with($destination->image, 'http://') || str_starts_with($destination->image, 'https://') || str_starts_with($destination->image, '/') => $destination->image,
        default => asset('storage/' . $destination->image),
    };
@endphp

@section('content')
    <section class="bg-[#fffaf2] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <a href="{{ route('public.destinations.index') }}" class="text-sm font-bold text-[#a34b34] hover:text-[#173d36]">Kembali ke destinasi</a>
            <div class="mt-10 grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div class="overflow-hidden rounded-[2rem] bg-[#c9a978]">
                    <img src="{{ $heroImage }}" alt="{{ $destination->title }}" class="aspect-[4/3] h-full w-full object-cover">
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
@endsection
