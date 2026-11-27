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

    <section class="border-t border-[#173d36]/10 bg-[#fffaf2] py-20 text-[#173d36] sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.22em] text-[#a34b34]">
                <span class="h-0.5 w-6 bg-[#d76642]"></span>
                Nilai Jelajah Cirebon
            </div>
            <h2 class="mt-4 font-serif text-3xl font-bold text-[#173d36] sm:text-4xl">Prinsip & Nilai Bersama</h2>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                <div class="rounded-2xl border border-[#173d36]/10 bg-[#f5efe5]/70 p-8 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <span class="font-serif text-4xl font-bold text-[#d76642]">01</span>
                    <h3 class="mt-4 font-serif text-2xl font-bold text-[#173d36]">Mengenalkan</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#4b665f]">Membuka akses pada informasi budaya, sejarah, dan pariwisata lokal Cirebon bagi masyarakat luas.</p>
                </div>
                <div class="rounded-2xl border border-[#173d36]/10 bg-[#f5efe5]/70 p-8 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <span class="font-serif text-4xl font-bold text-[#173d36]">02</span>
                    <h3 class="mt-4 font-serif text-2xl font-bold text-[#173d36]">Merawat</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#4b665f]">Mendokumentasikan cerita dan kearifan lokal agar tetap hidup dan lestari bagi generasi masa depan.</p>
                </div>
                <div class="rounded-2xl border border-[#173d36]/10 bg-[#f5efe5]/70 p-8 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <span class="font-serif text-4xl font-bold text-[#a34b34]">03</span>
                    <h3 class="mt-4 font-serif text-2xl font-bold text-[#173d36]">Menggerakkan</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#4b665f]">Mendorong kecintaan terhadap kearifan lokal serta menumbuhkan ekonomi kreatif dan pariwisata daerah.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
