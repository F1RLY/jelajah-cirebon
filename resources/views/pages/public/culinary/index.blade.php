@extends('layouts.public')

@section('title', 'Kuliner Khas Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero eyebrow="Rasa Lokal" title="Mengenal Cirebon lewat hidangan di atas meja." description="Temukan makanan dan minuman khas yang membuat perjalanan ke Cirebon terasa lengkap." image="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1000&q=85" />
    <section class="bg-[#f5efe5] py-20 sm:py-28"><div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10"><x-public.filter-bar placeholder="Cari kuliner khas Cirebon..." /><div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <x-public.content-card title="Empal Gentong" category="Makanan berkuah" meta="Kuliner khas" description="Hidangan berkuah santan dengan rempah yang hangat dan kaya rasa." image="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=85" />
        <x-public.content-card title="Nasi Jamblang" category="Makanan tradisional" meta="Kuliner khas" description="Nasi dengan pilihan lauk yang disajikan dalam balutan daun jati." image="https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=900&q=85" />
        <x-public.content-card title="Tahu Gejrot" category="Jajanan" meta="Kuliner khas" description="Tahu dengan kuah gula merah, bawang, dan cabai yang segar." image="https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=900&q=85" />
    </div></div></section>
@endsection
