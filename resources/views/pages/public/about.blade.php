@extends('layouts.public')

@section('title', 'Tentang Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero
        eyebrow="Tentang Cirebon"
        title="Ruang pertemuan budaya, sejarah, dan rasa."
        description="Cirebon adalah kota pesisir yang menyimpan pertemuan banyak pengaruh. Jelajah Cirebon hadir untuk menghimpun cerita itu dalam satu ruang digital yang mudah diakses."
        image="https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=1000&q=85"
    />

    <section class="bg-[#f5efe5] py-24 sm:py-32">
        <div class="mx-auto grid max-w-7xl gap-14 px-5 sm:px-8 lg:grid-cols-[0.8fr_1.2fr] lg:px-10">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">Cerita wilayah</p>
                <h2 class="mt-5 font-serif text-4xl leading-tight text-[#173d36] sm:text-5xl">Mengenal Cirebon lebih dekat.</h2>
            </div>
            <div class="space-y-6 text-lg leading-8 text-[#4b665f]">
                <p>Cirebon berkembang di jalur pesisir utara Jawa sebagai ruang bertemunya budaya, perdagangan, dan tradisi. Jejak itu terasa dalam arsitektur keraton, kesenian, bahasa, hingga sajian sehari-hari.</p>
                <p>Jelajah Cirebon mengajak masyarakat lokal, wisatawan, pelajar, dan siapa pun yang ingin belajar untuk menemukan cerita tersebut secara terstruktur dan nyaman.</p>
            </div>
        </div>
    </section>

    <section class="bg-[#173d36] py-24 text-[#fffaf2] sm:py-32">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#e8b78f]">Nilai Jelajah Cirebon</p>
            <div class="mt-12 grid gap-10 md:grid-cols-3">
                <div class="border-t border-[#fffaf2]/30 pt-5"><h2 class="font-serif text-3xl">Mengenalkan</h2><p class="mt-3 leading-7 text-[#fffaf2]/70">Membuka akses pada informasi budaya dan pariwisata lokal.</p></div>
                <div class="border-t border-[#fffaf2]/30 pt-5"><h2 class="font-serif text-3xl">Merawat</h2><p class="mt-3 leading-7 text-[#fffaf2]/70">Mendokumentasikan cerita agar tetap dekat dengan generasi baru.</p></div>
                <div class="border-t border-[#fffaf2]/30 pt-5"><h2 class="font-serif text-3xl">Menggerakkan</h2><p class="mt-3 leading-7 text-[#fffaf2]/70">Mendorong lebih banyak orang untuk mengenal dan mengunjungi Cirebon.</p></div>
            </div>
        </div>
    </section>
@endsection
