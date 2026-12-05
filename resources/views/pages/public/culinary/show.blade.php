@extends('layouts.public')

@section('title', $culinary->title . ' — Jelajah Cirebon')

@php
    $heroImage = match (true) {
        blank($culinary->image) => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1300&q=85',
        str_starts_with($culinary->image, 'http://') || str_starts_with($culinary->image, 'https://') || str_starts_with($culinary->image, '/') => $culinary->image,
        default => asset('storage/' . $culinary->image),
    };
@endphp

@section('content')
    <section class="bg-[#fffaf2] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <a href="{{ route('public.culinary.index') }}" class="text-sm font-bold text-[#a34b34] hover:text-[#173d36]">Kembali ke kuliner</a>
            <div class="mt-10 grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div class="overflow-hidden rounded-[2rem] bg-[#c9a978]">
                    <img src="{{ $heroImage }}" alt="{{ $culinary->title }}" class="aspect-[4/3] h-full w-full object-cover">
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                        {{ $culinary->category?->name ?? 'Kuliner' }}
                        @if ($culinary->region)
                            &middot; {{ $culinary->region }}
                        @endif
                    </p>
                    <h1 class="mt-5 font-serif text-5xl leading-tight text-[#173d36]">{{ $culinary->title }}</h1>
                    @if ($culinary->excerpt)
                        <p class="mt-7 text-lg leading-8 text-[#4b665f]">{{ $culinary->excerpt }}</p>
                    @endif
                    <div class="mt-10 grid grid-cols-2 gap-5 border-t border-[#173d36]/10 pt-6 text-sm">
                        <div>
                            <p class="text-[#4b665f]">Kategori kuliner</p>
                            <p class="mt-1 font-bold">{{ $culinary->category?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[#4b665f]">Wilayah</p>
                            <p class="mt-1 font-bold">{{ $culinary->region ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f5efe5] py-20 sm:py-28">
        <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1fr_0.7fr] lg:px-10">
            <div>
                <h2 class="font-serif text-3xl text-[#173d36]">Tentang hidangan &amp; cita rasa</h2>
                <div class="mt-5 space-y-4 text-lg leading-8 text-[#4b665f]">
                    {!! nl2br(e($culinary->description)) !!}
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">Informasi lokasi</p>
                    <p class="mt-4 font-serif text-2xl text-[#173d36]">{{ $culinary->region ?: 'Cirebon' }}</p>
                    <p class="mt-2 text-sm leading-6 text-[#4b665f]">
                        {{ $culinary->address ?: 'Detail alamat belum dilengkapi oleh pengelola.' }}
                    </p>

                    @if ($culinary->price_info)
                        <div class="mt-5 border-t border-[#173d36]/10 pt-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#5a7870]">Estimasi Harga</p>
                            <p class="mt-1 text-sm text-[#173d36]">{{ $culinary->price_info }}</p>
                        </div>
                    @endif

                    @if ($culinary->latitude && $culinary->longitude)
                        <div class="mt-5">
                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ $culinary->latitude }},{{ $culinary->longitude }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-full bg-[#173d36] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#fffaf2] transition hover:bg-[#d76642]"
                            >
                                Buka di Google Maps
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
