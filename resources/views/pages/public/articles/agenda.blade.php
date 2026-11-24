@extends('layouts.public')

@section('title', 'Agenda Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero eyebrow="Agenda Cirebon" title="Temukan kegiatan yang sedang berlangsung." description="Catat festival, pertunjukan, pameran, dan kegiatan budaya yang bisa kamu kunjungi di Cirebon." image="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1000&q=85" />
    <section class="bg-[#f5efe5] py-20 sm:py-28"><div class="mx-auto max-w-5xl px-5 sm:px-8 lg:px-10"><div class="divide-y divide-[#173d36]/10 border-y border-[#173d36]/10">
        <a href="#" class="group grid gap-4 py-8 transition hover:px-3 sm:grid-cols-[170px_1fr_auto] sm:items-center"><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">Segera hadir</p><p class="mt-2 text-sm text-[#4b665f]">Cirebon</p></div><h2 class="font-serif text-3xl text-[#173d36] transition group-hover:text-[#d76642]">Festival budaya dan ruang kreatif Cirebon</h2><span class="text-sm font-bold text-[#a34b34]">Detail</span></a>
        <a href="#" class="group grid gap-4 py-8 transition hover:px-3 sm:grid-cols-[170px_1fr_auto] sm:items-center"><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">Jelajah mingguan</p><p class="mt-2 text-sm text-[#4b665f]">Kota Cirebon</p></div><h2 class="font-serif text-3xl text-[#173d36] transition group-hover:text-[#d76642]">Menyusuri sejarah di pusat kota</h2><span class="text-sm font-bold text-[#a34b34]">Detail</span></a>
        <a href="#" class="group grid gap-4 py-8 transition hover:px-3 sm:grid-cols-[170px_1fr_auto] sm:items-center"><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">Pameran</p><p class="mt-2 text-sm text-[#4b665f]">Kabupaten Cirebon</p></div><h2 class="font-serif text-3xl text-[#173d36] transition group-hover:text-[#d76642]">Batik dan kerajinan dari pesisir</h2><span class="text-sm font-bold text-[#a34b34]">Detail</span></a>
    </div></div></section>
@endsection
