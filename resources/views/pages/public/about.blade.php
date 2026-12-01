@extends('layouts.public')

@section('title', 'Tentang Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero
        eyebrow="Tentang Cirebon"
        title="Ruang pertemuan budaya, sejarah, dan rasa."
        description="Cirebon merupakan wilayah pesisir di Jawa Barat yang terbagi menjadi Kota dan Kabupaten Cirebon. Dikenal dengan julukan Caruban (campuran), daerah ini menjadi titik temu beragam suku, bahasa, dan tradisi yang melahirkan identitas budaya Cirebon yang khas dan terbuka."
        image="https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=1000&q=85"
        badge="Caruban Nagari"
    />

    <!-- Cerita Wilayah -->
    <section class="bg-[#f5efe5] py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:items-start">
                <div>
                    <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                        <span class="h-0.5 w-6 bg-[#d76642]"></span>
                        Cerita Wilayah
                    </div>
                    <h2 class="mt-4 font-serif text-3xl font-bold leading-tight text-[#173d36] sm:text-4xl lg:text-5xl">
                        Mengenal Cirebon lebih dekat.
                    </h2>
                </div>
                <div class="space-y-6 text-base leading-relaxed text-[#4b665f] sm:text-lg sm:leading-8">
                    <p>Tumbuh di jalur pesisir utara Jawa, Cirebon menyimpan jejak pertemuan budaya dan sejarah yang kuat dalam arsitektur keraton, motif batik Mega Mendung, kesenian tari topeng, hingga sajian kuliner pesisirnya.</p>
                    <p>Melalui Jelajah Cirebon, siapa pun dapat mengenal warisan tersebut lebih dekat—mulai dari kisah masa lalu hingga tradisi yang masih hidup sampai hari ini.</p>

                    <div class="grid gap-4 pt-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-4 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#d76642]/30 hover:shadow-md">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Julukan</span>
                            <span class="mt-1 block font-serif text-base font-bold text-[#173d36]">Kota Wali &amp; Caruban</span>
                        </div>
                        <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-4 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#d76642]/30 hover:shadow-md">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Wilayah</span>
                            <span class="mt-1 block font-serif text-base font-bold text-[#173d36]">Kota &amp; Kab. Cirebon</span>
                        </div>
                        <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-4 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#d76642]/30 hover:shadow-md">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Kawasan</span>
                            <span class="mt-1 block font-serif text-base font-bold text-[#173d36]">Pesisir Pantura Jabar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Letak Geografis & Pembagian Wilayah (Kota & Kabupaten Cirebon) -->
    <section class="relative isolate overflow-hidden bg-[#173d36] py-20 text-[#fffaf2] sm:py-24">
        <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-32 -top-24 -z-10 size-96 rotate-12 object-contain opacity-[0.12] mix-blend-screen lg:size-[28rem]">
        <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -bottom-36 -left-32 -z-10 hidden size-80 -rotate-12 object-contain opacity-[0.10] mix-blend-screen lg:block">
        <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.22em] text-[#e8b78f]">
                    <span class="h-0.5 w-6 bg-[#e8b78f]"></span>
                    Letak &amp; Wilayah
                </div>
                <h2 class="mt-4 font-serif text-3xl font-bold leading-tight sm:text-4xl">
                    Dua Wilayah, Satu Identitas Budaya
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-[#fffaf2]/75 sm:text-base">
                    Berada di pesisir timur Jawa Barat dan berbatasan langsung dengan Jawa Tengah, Cirebon menjadi gerbang strategis jalur Pantai Utara (Pantura) yang terbagi menjadi dua wilayah administratif.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                <!-- Kota Cirebon -->
                <div class="rounded-3xl border border-white/15 bg-white/5 p-7 backdrop-blur transition duration-300 hover:-translate-y-1.5 hover:border-[#e8b78f]/40 hover:shadow-xl hover:shadow-black/20 sm:p-8">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex rounded-full bg-[#d76642] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">
                            Pusat Sejarah &amp; Pesisir
                        </span>
                        <svg class="size-5 text-[#e8b78f]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3 class="mt-5 font-serif text-2xl font-bold text-[#fffaf2]">Kota Cirebon</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#fffaf2]/80">
                        Menjadi pusat pemerintahan, kawasan kota tua, serta rumah bagi keraton-keraton bersejarah seperti Keraton Kasepuhan, Kanoman, dan Kacirebonan, Masjid Agung Sang Cipta Rasa, hingga kawasan pesisir Pelabuhan Muara Jati.
                    </p>
                </div>

                <!-- Kabupaten Cirebon -->
                <div class="rounded-3xl border border-white/15 bg-white/5 p-7 backdrop-blur transition duration-300 hover:-translate-y-1.5 hover:border-[#e8b78f]/40 hover:shadow-xl hover:shadow-black/20 sm:p-8">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex rounded-full bg-[#e8b78f]/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#e8b78f]">
                            Sentra Kriya &amp; Tradisi
                        </span>
                        <svg class="size-5 text-[#e8b78f]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V9l7-5 7 5v12"/><path d="M9 21v-6a3 3 0 0 1 6 0v6"/></svg>
                    </div>
                    <h3 class="mt-5 font-serif text-2xl font-bold text-[#fffaf2]">Kabupaten Cirebon</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#fffaf2]/80">
                        Membentang luas dari pesisir utara hingga perbukitan di selatan, menaungi sentra Batik Trusmi di Plered, kawasan wisata religi Makam Sunan Gunung Jati, tradisi nelayan Nadran, serta kuliner khas seperti Nasi Jamblang dan Tahu Gejrot.
                    </p>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border border-white/10 bg-black/15 px-5 py-4 text-xs leading-relaxed text-[#fffaf2]/70 sm:text-sm">
                <strong class="text-[#e8b78f]">Batas Geografis:</strong> Sebelah utara berbatasan dengan Laut Jawa, barat laut dengan Kabupaten Indramayu, selatan dengan Kabupaten Majalengka dan Kuningan, serta timur dengan Kabupaten Brebes (Jawa Tengah).
            </div>
        </div>
    </section>

    <!-- Nilai Jelajah Cirebon -->
    <section class="border-t border-[#173d36]/10 bg-[#fffaf2] py-20 text-[#173d36] sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.22em] text-[#a34b34]">
                <span class="h-0.5 w-6 bg-[#d76642]"></span>
                Nilai Jelajah Cirebon
            </div>
            <h2 class="mt-4 font-serif text-3xl font-bold text-[#173d36] sm:text-4xl">Prinsip &amp; Nilai Bersama</h2>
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
