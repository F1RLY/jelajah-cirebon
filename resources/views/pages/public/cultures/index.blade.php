@extends('layouts.public')

@section('title', 'Budaya Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero eyebrow="Budaya Cirebon" title="Warisan yang masih hidup sampai hari ini." description="Kenali tradisi, kesenian, kerajinan, dan peninggalan sejarah yang membentuk identitas Cirebon." image="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1000&q=85" />

    <section class="bg-[#f5efe5] py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <x-public.filter-bar placeholder="Cari budaya, tradisi, atau kesenian..." />
            <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <x-public.content-card title="Batik Mega Mendung" category="Kerajinan" meta="Kota Cirebon" description="Motif awan berlapis yang menjadi salah satu identitas visual Cirebon." image="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=900&q=85" :href="route('public.cultures.show', 'batik-mega-mendung')" />
                <x-public.content-card title="Tari Topeng Cirebon" category="Kesenian" meta="Tradisi" description="Kesenian tari yang menghadirkan karakter dan cerita melalui topeng." image="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=900&q=85" :href="route('public.cultures.show', 'tari-topeng-cirebon')" />
                <x-public.content-card title="Keraton Kasepuhan" category="Sejarah" meta="Kota Cirebon" description="Kompleks keraton yang merekam perjalanan panjang sejarah Cirebon." image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=900&q=85" :href="route('public.cultures.show', 'keraton-kasepuhan')" />
            </div>
        </div>
    </section>
@endsection
