@extends('layouts.public')

@section('title', 'Berita Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero eyebrow="Berita dan Cerita" title="Kabar terbaru dari ruang budaya Cirebon." description="Baca artikel, kabar pelestarian, dan cerita perjalanan yang membuat Cirebon terus bergerak." image="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=1000&q=85" />
    <section class="bg-[#f5efe5] py-20 sm:py-28"><div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10"><x-public.filter-bar placeholder="Cari berita atau artikel..." /><div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <x-public.content-card title="Merawat cerita lokal lewat generasi baru" category="Pelestarian" meta="5 menit baca" description="Tentang cara komunitas menjaga tradisi tetap dekat dengan kehidupan sehari-hari." image="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=900&q=85" :href="route('public.articles.show', 'merawat-cerita-lokal')" />
        <x-public.content-card title="Tiga alasan memulai perjalanan dari kota" category="Rekomendasi" meta="4 menit baca" description="Rangkaian pengalaman untuk mengenal Cirebon dari pusat sejarahnya." image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=900&q=85" :href="route('public.articles.show', 'tiga-alasan-perjalanan')" />
        <x-public.content-card title="Rasa yang diwariskan di meja makan" category="Kuliner" meta="6 menit baca" description="Membaca memori keluarga dan identitas daerah melalui kuliner khas." image="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=900&q=85" :href="route('public.articles.show', 'rasa-yang-diwariskan')" />
    </div></div></section>
@endsection
