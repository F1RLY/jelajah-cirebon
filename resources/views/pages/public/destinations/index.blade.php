@extends('layouts.public')

@section('title', 'Destinasi Wisata — Jelajah Cirebon')

@section('content')
    <x-public.page-hero eyebrow="Pariwisata Cirebon" title="Temukan tempat untuk singgah dan pulang membawa cerita." description="Dari ruang sejarah hingga sudut kota yang hangat, pilih perjalananmu di Kota dan Kabupaten Cirebon." image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1000&q=85" />
    <section class="bg-[#f5efe5] py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <x-public.filter-bar placeholder="Cari destinasi wisata..." :categories="$categories" />

            @if ($destinations->isNotEmpty())
                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($destinations as $destination)
                        <x-public.content-card
                            :title="$destination->title"
                            :category="$destination->category?->name ?? 'Wisata'"
                            :meta="$destination->region"
                            :description="$destination->excerpt ?: str($destination->description)->limit(140)"
                            :image="$destination->image"
                            fallback-image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=900&q=85"
                            :href="route('public.destinations.show', $destination->slug)"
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
        </div>
    </section>
@endsection
