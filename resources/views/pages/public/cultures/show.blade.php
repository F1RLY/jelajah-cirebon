@extends('layouts.public')

@section('title', 'Batik Mega Mendung — Jelajah Cirebon')

@section('content')
    <section class="bg-[#fffaf2] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <a href="{{ route('public.cultures.index') }}" class="text-sm font-bold text-[#a34b34] hover:text-[#173d36]">Kembali ke budaya</a>
            <div class="mt-10 grid gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                <div class="overflow-hidden rounded-[2rem] bg-[#c9a978]"><img src="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1300&q=85" alt="Motif Batik Mega Mendung" class="aspect-[4/3] h-full w-full object-cover"></div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">Kerajinan · Kota Cirebon</p>
                    <h1 class="mt-5 font-serif text-5xl leading-tight text-[#173d36]">Batik Mega Mendung</h1>
                    <p class="mt-7 text-lg leading-8 text-[#4b665f]">Motif awan berlapis dengan bentuk yang kuat dan warna yang khas. Mega Mendung menjadi salah satu karya budaya yang paling mudah dikenali dari Cirebon.</p>
                    <dl class="mt-10 grid grid-cols-2 gap-5 border-t border-[#173d36]/10 pt-6 text-sm"><div><dt class="text-[#4b665f]">Kategori</dt><dd class="mt-1 font-bold text-[#173d36]">Kerajinan</dd></div><div><dt class="text-[#4b665f]">Wilayah</dt><dd class="mt-1 font-bold text-[#173d36]">Kota Cirebon</dd></div></dl>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-[#f5efe5] py-20 sm:py-28"><div class="mx-auto max-w-3xl px-5 sm:px-8"><h2 class="font-serif text-3xl text-[#173d36]">Tentang karya ini</h2><p class="mt-5 text-lg leading-8 text-[#4b665f]">Dalam rancangan konten final, bagian ini akan berisi sejarah, proses pembuatan, makna motif, serta sumber informasi yang sudah diverifikasi.</p></div></section>
@endsection
