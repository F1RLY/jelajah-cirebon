@extends('layouts.public')

@section('title', 'Destinasi Wisata — Jelajah Cirebon')

@section('content')
    <x-public.page-hero eyebrow="Pariwisata Cirebon" title="Temukan tempat untuk singgah dan pulang membawa cerita." description="Dari ruang sejarah hingga sudut kota yang hangat, pilih perjalananmu di Kota dan Kabupaten Cirebon." image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1000&q=85" />
    <section class="bg-[#f5efe5] py-20 sm:py-28"><div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10"><x-public.filter-bar placeholder="Cari destinasi wisata..." /><div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <x-public.content-card title="Keraton Kasepuhan" category="Wisata sejarah" meta="Kota Cirebon" description="Menelusuri halaman dan arsitektur yang menyimpan jejak sejarah Cirebon." image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=900&q=85" :href="route('public.destinations.show', 'keraton-kasepuhan')" />
        <x-public.content-card title="Masjid Agung Sang Cipta Rasa" category="Wisata religi" meta="Kota Cirebon" description="Ruang ibadah bersejarah dengan arsitektur dan tradisi yang kuat." image="https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=900&q=85" :href="route('public.destinations.show', 'masjid-agung-sang-cipta-rasa')" />
        <x-public.content-card title="Pesisir Cirebon" category="Wisata keluarga" meta="Kota Cirebon" description="Menikmati suasana pesisir dan langit senja di utara Cirebon." image="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=900&q=85" :href="route('public.destinations.show', 'pesisir-cirebon')" />
    </div></div></section>
@endsection
