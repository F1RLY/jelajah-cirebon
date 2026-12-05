@extends('layouts.public')

@section('title', 'Jelajah Cirebon — Eksplorasi Budaya, Sejarah & Wisata Pesisir')

@section('content')
    <!-- HERO SECTION WITH CIREBON HERITAGE ACCENTS -->
    <section id="atas" class="relative isolate overflow-hidden bg-gradient-to-b from-[#f9f5ee] via-[#f5efe5] to-[#fffaf2] pt-4 pb-10 sm:pb-14 lg:pb-16">
        <!-- Megamendung SVG Background Watermark -->
        <div class="pointer-events-none absolute -top-16 -right-16 size-[460px] opacity-[0.045] lg:opacity-[0.06] text-[#173d36] select-none" aria-hidden="true">
            <svg viewBox="0 0 200 200" fill="currentColor">
                <path d="M40 100 C 30 75, 60 50, 95 60 C 115 35, 155 45, 165 75 C 190 75, 200 105, 185 125 C 170 145, 140 145, 125 135 C 110 155, 75 155, 60 135 C 40 140, 25 120, 40 100 Z"/>
                <path d="M55 98 C 48 82, 68 65, 92 72 C 105 55, 132 62, 140 82 C 158 82, 164 102, 153 115 C 142 128, 122 128, 112 121 C 102 135, 78 135, 68 121 C 55 124, 45 111, 55 98 Z" fill="#fffaf2"/>
            </svg>
        </div>

        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-8 sm:px-8 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14 lg:px-10 lg:py-14">
            <!-- Text Content -->
            <div class="max-w-2xl">
                <!-- Badge Motif Tradisi -->
                <div class="mb-5 inline-flex items-center gap-2.5 rounded-full border border-[#d76642]/30 bg-[#fffaf2]/90 px-4 py-1.5 shadow-sm backdrop-blur">
                    <span class="flex size-2 rounded-full bg-[#d76642] animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.22em] text-[#a34b34]">Pesona Cirebon &middot; Caruban Nagari</span>
                </div>

                <h1 class="font-serif text-4xl font-bold leading-[1.08] tracking-tight text-[#173d36] sm:text-5xl lg:text-6xl">
                    Jelajah Pesona Budaya & Wisata <span class="relative whitespace-nowrap text-[#d76642]">
                        <span class="relative z-10">Kota Wali</span>
                        <span class="absolute bottom-1.5 left-0 -z-0 h-3 w-full bg-[#e8b78f]/40 rounded-sm"></span>
                    </span>
                </h1>

                <p class="mt-6 text-base leading-relaxed text-[#43635b] sm:text-lg sm:leading-8">
                    Temukan keanggunan keraton peninggalan Sunan Gunung Jati, kemegahan motif Batik Megamendung, pementasan sakral Tari Topeng, serta kenikmatan legendaris kuliner pesisir.
                </p>

                <!-- Search / Shortcut Quick Action -->
                <div class="mt-8 flex flex-col gap-3.5 sm:flex-row sm:items-center">
                    <a href="{{ route('public.destinations.index') }}" class="group inline-flex min-h-12 items-center justify-center gap-3 rounded-full bg-[#d76642] px-7 py-3 text-sm font-bold text-[#fffaf2] shadow-lg shadow-[#d76642]/25 transition duration-200 hover:-translate-y-0.5 hover:bg-[#c45634] hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-[#173d36]">
                        <span>Jelajahi Destinasi</span>
                        <span class="flex size-6 items-center justify-center rounded-full bg-white/20 transition-transform duration-200 group-hover:translate-x-0.5">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                    </a>
                    <a href="{{ route('public.cultures.index') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border-2 border-[#173d36]/20 bg-[#fffaf2]/70 px-6 py-3 text-sm font-bold text-[#173d36] backdrop-blur transition duration-200 hover:-translate-y-0.5 hover:border-[#d76642] hover:bg-[#fffaf2] hover:text-[#a34b34] focus:outline-none focus:ring-2 focus:ring-[#d76642]">
                        <svg class="size-4 text-[#d76642]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polygon points="10 8 16 12 10 16 10 8"></polygon>
                        </svg>
                        <span>Mengenal Tradisi</span>
                    </a>
                </div>

                <!-- Heritage Statistics Bar -->
                <div class="mt-10 grid grid-cols-3 gap-4 border-t border-[#173d36]/15 pt-6 text-left">
                    <div class="rounded-xl border border-[#173d36]/5 bg-[#fffaf2]/60 p-3 sm:p-4 backdrop-blur">
                        <span class="block font-serif text-2xl font-bold text-[#173d36] sm:text-3xl">4+</span>
                        <span class="mt-0.5 block text-xs font-semibold text-[#5a7870] uppercase tracking-wider">Keraton Bersejarah</span>
                    </div>
                    <div class="rounded-xl border border-[#173d36]/5 bg-[#fffaf2]/60 p-3 sm:p-4 backdrop-blur">
                        <span class="block font-serif text-2xl font-bold text-[#d76642] sm:text-3xl">50+</span>
                        <span class="mt-0.5 block text-xs font-semibold text-[#5a7870] uppercase tracking-wider">Destinasi & Budaya</span>
                    </div>
                    <div class="rounded-xl border border-[#173d36]/5 bg-[#fffaf2]/60 p-3 sm:p-4 backdrop-blur">
                        <span class="block font-serif text-2xl font-bold text-[#173d36] sm:text-3xl">600+</span>
                        <span class="mt-0.5 block text-xs font-semibold text-[#5a7870] uppercase tracking-wider">Tahun Sejarah</span>
                    </div>
                </div>
            </div>

            <!-- Hero Visual Composition -->
            <div class="relative">
                <!-- Outer Frame with Cirebon Heritage Motif Styling -->
                <div
                    id="hero-slider"
                    role="region"
                    aria-roledescription="carousel"
                    aria-label="Galeri ikon Kota Cirebon"
                    class="group relative mx-auto aspect-[4/4.5] w-full max-w-md overflow-hidden rounded-[2.5rem] border-4 border-[#fffaf2] bg-[#c9a978] shadow-2xl shadow-[#173d36]/20 lg:max-w-none"
                >
                    <div data-hero-track class="flex h-full w-full transition-transform duration-700 ease-out">
                        <div class="h-full w-full shrink-0">
                            <img src="{{ asset('images/hero3.webp') }}" alt="Keraton Kasepuhan Cirebon" class="h-full w-full object-cover" loading="eager">
                        </div>
                        <div class="h-full w-full shrink-0">
                            <img src="{{ asset('images/hero2.webp') }}" alt="Kantor Walikota Cirebon" class="h-full w-full object-cover" loading="lazy">
                        </div>
                        <div class="h-full w-full shrink-0">
                            <img src="{{ asset('images/hero1.webp') }}" alt="Gerbang Selamat Datang di Kota Cirebon" class="h-full w-full object-cover" loading="lazy">
                        </div>
                    </div>

                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#173d36]/80 via-transparent to-black/10"></div>

                    <!-- Overlay Inside Image -->
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 p-6 pb-16 sm:p-8 sm:pb-20 lg:pb-16">
                        <div id="hero-caption" class="transition-opacity duration-300 opacity-100">
                            <span id="hero-badge" class="inline-flex items-center rounded-full bg-[#d76642] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-sm">
                                Wisata Sejarah
                            </span>
                            <h2 id="hero-title" class="mt-2.5 font-serif text-2xl font-bold text-[#fffaf2] sm:text-3xl leading-snug">Keraton Kasepuhan</h2>
                            <p id="hero-desc" class="mt-1 text-xs text-[#fffaf2]/90 leading-relaxed max-w-xs sm:max-w-sm">Saksi bisu peradaban keraton &amp; toleransi budaya Nusantara.</p>
                        </div>
                    </div>
                </div>

                <!-- Floating Culture Badge: Tari Topeng & Batik -->
                <div class="absolute -bottom-6 -left-4 sm:-left-6 flex items-center gap-3.5 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-3.5 shadow-xl shadow-[#173d36]/15 backdrop-blur max-w-[260px]">
                    <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-[#173d36] to-[#24574d]">
                        <img src="{{ asset('images/smalltopen.webp') }}" alt="Ilustrasi Tari Topeng Cirebon" class="size-full object-cover" loading="lazy">
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Kesenian Adiluhung</p>
                        <p class="font-serif text-sm font-bold text-[#173d36]">Tari Topeng Cirebon</p>
                        <p class="text-[11px] text-[#5a7870]">Filosofi 5 Watak Manusia</p>
                    </div>
                </div>

                <!-- Floating Megamendung Badge -->
                <div class="absolute -top-4 -right-3 sm:-right-4 hidden sm:flex items-center gap-3 rounded-2xl border border-[#d76642]/20 bg-[#fffaf2] px-4 py-3 shadow-lg shadow-[#173d36]/10 backdrop-blur">
                    <div class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#d76642]/10">
                        <img src="{{ asset('images/smallbatik.webp') }}" alt="Motif Batik Mega Mendung" class="size-full object-cover" loading="lazy">
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Batik Khas</span>
                        <span class="block font-serif text-sm font-bold text-[#173d36]">Mega Mendung</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KATEGORI EKSPLORASI DENGAN ICON KARTU MODERN BERGAYA -->
    <div class="bg-[#fffaf2] pt-4 pb-2">
        <section class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4 lg:gap-6">
                <!-- Item 1: Budaya -->
                <a href="{{ route('public.cultures.index') }}" class="group relative flex flex-col items-center rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-5 text-center shadow-lg shadow-[#173d36]/5 transition duration-300 hover:-translate-y-1 hover:border-[#d76642]/40 hover:shadow-xl">
                    <div class="flex size-14 items-center justify-center rounded-2xl bg-[#f5efe5] text-[#173d36] transition-colors duration-300 group-hover:bg-[#d76642] group-hover:text-white">
                        <!-- Icon Candi / Keraton / Cultural Landmark -->
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18"/>
                            <path d="M5 21V9l7-5 7 5v12"/>
                            <path d="M9 21v-6a3 3 0 0 1 6 0v6"/>
                            <circle cx="12" cy="7" r="1"/>
                        </svg>
                    </div>
                    <h3 class="mt-3.5 font-serif text-base font-bold text-[#173d36] group-hover:text-[#d76642]">Budaya & Tradisi</h3>
                    <p class="mt-1 text-xs text-[#5a7870]">Keraton, Tari & Adat</p>
                </a>

                <!-- Item 2: Wisata -->
                <a href="{{ route('public.destinations.index') }}" class="group relative flex flex-col items-center rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-5 text-center shadow-lg shadow-[#173d36]/5 transition duration-300 hover:-translate-y-1 hover:border-[#d76642]/40 hover:shadow-xl">
                    <div class="flex size-14 items-center justify-center rounded-2xl bg-[#f5efe5] text-[#173d36] transition-colors duration-300 group-hover:bg-[#173d36] group-hover:text-[#e8b78f]">
                        <!-- Icon Map Pin & Destination -->
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <h3 class="mt-3.5 font-serif text-base font-bold text-[#173d36] group-hover:text-[#d76642]">Destinasi Wisata</h3>
                    <p class="mt-1 text-xs text-[#5a7870]">Sejarah, Religi & Alam</p>
                </a>

                <!-- Item 3: Kuliner -->
                <a href="{{ route('public.culinary.index') }}" class="group relative flex flex-col items-center rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-5 text-center shadow-lg shadow-[#173d36]/5 transition duration-300 hover:-translate-y-1 hover:border-[#d76642]/40 hover:shadow-xl">
                    <div class="flex size-14 items-center justify-center rounded-2xl bg-[#f5efe5] text-[#173d36] transition-colors duration-300 group-hover:bg-[#d76642] group-hover:text-white">
                        <!-- Icon Bowl / Kuliner -->
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v3"/>
                            <path d="M8 2v3"/>
                            <path d="M16 2v3"/>
                            <path d="M21 11a9 9 0 0 1-18 0v-1h18z"/>
                            <path d="M7 19h10"/>
                        </svg>
                    </div>
                    <h3 class="mt-3.5 font-serif text-base font-bold text-[#173d36] group-hover:text-[#d76642]">Kuliner Khas</h3>
                    <p class="mt-1 text-xs text-[#5a7870]">Empal Gentong & Jamblang</p>
                </a>

                <!-- Item 4: Agenda & Berita -->
                <a href="{{ route('public.articles.agenda') }}" class="group relative flex flex-col items-center rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-5 text-center shadow-lg shadow-[#173d36]/5 transition duration-300 hover:-translate-y-1 hover:border-[#d76642]/40 hover:shadow-xl">
                    <div class="flex size-14 items-center justify-center rounded-2xl bg-[#f5efe5] text-[#173d36] transition-colors duration-300 group-hover:bg-[#173d36] group-hover:text-[#e8b78f]">
                        <!-- Icon Calendar / Event -->
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 2v4"/>
                            <path d="M16 2v4"/>
                            <rect width="18" height="18" x="3" y="4" rx="2"/>
                            <path d="M3 10h18"/>
                            <path d="M8 14h.01"/>
                            <path d="M12 14h.01"/>
                            <path d="M16 14h.01"/>
                        </svg>
                    </div>
                    <h3 class="mt-3.5 font-serif text-base font-bold text-[#173d36] group-hover:text-[#d76642]">Agenda & Event</h3>
                    <p class="mt-1 text-xs text-[#5a7870]">Festival & Ritual Tradisi</p>
                </a>
            </div>
        </section>
    </div>

    <!-- SECTION CERITA & PILAR BUDAYA CIREBON -->
    <section id="cerita" class="bg-[#fffaf2] pt-14 pb-20 sm:pt-20 sm:pb-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
                <div>
                    <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.22em] text-[#a34b34]">
                        <span class="h-0.5 w-6 bg-[#d76642]"></span>
                        Identitas Caruban Nagari
                    </div>
                    <h2 class="mt-4 max-w-md font-serif text-3xl font-bold leading-tight tracking-tight text-[#173d36] sm:text-4xl lg:text-5xl">
                        Satu Wilayah, Titik Silang Peradaban
                    </h2>
                </div>
                <p class="max-w-2xl text-base leading-relaxed text-[#4b665f] sm:text-lg">
                    Nama <em>Caruban</em> yang berarti "bercampur" mencerminkan identitas Cirebon sebagai wadah harmonis bertemunya beragam kultur mulai dari Sunda, Jawa, Tionghoa, Arab, hingga Eropa. Percampuran itu bukan sekadar persinggahan, melainkan menyatu dan melahirkan warna budaya baru yang khas. Nilai kebersamaan dan keterbukaan ini terus terpancar dari kearifan lokal keraton hingga tata hidup masyarakat pesisirnya sampai hari ini.
                </p>
            </div>

            <!-- Kartu Karakteristik Budaya -->
            <div class="mt-14 grid gap-6 md:grid-cols-3">
                <!-- Card 1 -->
                <article class="group relative rounded-2xl border border-[#173d36]/10 bg-gradient-to-b from-[#f5efe5]/50 to-[#fffaf2] p-8 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-[#d76642]/40">
                    <div class="flex size-12 items-center justify-center rounded-xl bg-[#d76642]/10 text-[#d76642] transition-colors duration-300 group-hover:bg-[#d76642] group-hover:text-white">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 font-serif text-2xl font-bold text-[#173d36]">Kearifan Keraton</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#4b665f]">
                        Keraton Kasepuhan, Kanoman, Kacirebonan, dan Keprabonan merawat tata busana, pusaka Kereta Singa Barong, dan upacara adat seperti Panjang Jimat.
                    </p>
                    <a href="{{ route('public.cultures.index') }}" class="mt-6 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#d76642] group-hover:text-[#a34b34]">
                        <span>Selengkapnya</span>
                        <svg class="size-3.5 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                </article>

                <!-- Card 2 -->
                <article class="group relative rounded-2xl border border-[#173d36]/10 bg-gradient-to-b from-[#f5efe5]/50 to-[#fffaf2] p-8 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-[#173d36]/40">
                    <div class="flex size-12 items-center justify-center rounded-xl bg-[#173d36]/10 text-[#173d36] transition-colors duration-300 group-hover:bg-[#173d36] group-hover:text-[#e8b78f]">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m19 11-8-8-8.6 8.6a2 2 0 0 0 0 2.8l5.2 5.2c.8.8 2 .8 2.8 0L19 11Z"/>
                            <path d="m5 2 5 5"/>
                            <path d="M2 13h15"/>
                            <path d="M22 20a2 2 0 1 1-4 0c0-1.6 1.7-2.4 2-4 .3 1.6 2 2.4 2 4Z"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 font-serif text-2xl font-bold text-[#173d36]">Batik & Seni Kriya</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#4b665f]">
                        Batik Trusmi dengan ragam Megamendung dan Wadasan memikat dunia dengan gradasi khas dan goresan garis tegas bernilai filosofis luhur.
                    </p>
                    <a href="{{ route('public.cultures.index') }}" class="mt-6 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#173d36] group-hover:text-[#d76642]">
                        <span>Koleksi Batik</span>
                        <svg class="size-3.5 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                </article>

                <!-- Card 3 -->
                <article class="group relative rounded-2xl border border-[#173d36]/10 bg-gradient-to-b from-[#f5efe5]/50 to-[#fffaf2] p-8 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-[#d76642]/40">
                    <div class="flex size-12 items-center justify-center rounded-xl bg-[#c9a978]/25 text-[#a34b34] transition-colors duration-300 group-hover:bg-[#a34b34] group-hover:text-white">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                            <path d="M2 12h20"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 font-serif text-2xl font-bold text-[#173d36]">Harmoni Pesisir</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#4b665f]">
                        Pesisir Cirebon menghadirkan dinamika pelabuhan tua Muara Jati, sentra perikanan udang rebon, dan toleransi multikultural yang rukun sejak abad ke-15.
                    </p>
                    <a href="{{ route('public.about') }}" class="mt-6 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#d76642] group-hover:text-[#a34b34]">
                        <span>Jejak Sejarah</span>
                        <svg class="size-3.5 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION DESTINASI UNGGULAN -->
    <section id="jelajah" class="relative isolate overflow-hidden bg-[#173d36] py-20 text-[#fffaf2] sm:py-28">
        <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-32 -top-24 -z-10 size-96 rotate-12 object-contain opacity-[0.12] mix-blend-screen lg:size-[30rem]">
        <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -bottom-36 -left-36 -z-10 hidden size-96 -rotate-12 object-contain opacity-[0.10] mix-blend-screen lg:block">
        <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div>
                    <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] text-[#e8b78f]">
                        <span class="h-0.5 w-6 bg-[#e8b78f]"></span>
                        Rekomendasi Wisata
                    </div>
                    <h2 class="mt-4 max-w-xl font-serif text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                        Destinasi Wajib Dikunjungi
                    </h2>
                </div>
                <a href="{{ route('public.destinations.index') }}" class="group inline-flex shrink-0 items-center gap-2.5 rounded-full border border-[#fffaf2]/30 px-6 py-3 text-xs font-semibold uppercase tracking-wider text-[#fffaf2] transition duration-200 hover:border-[#e8b78f] hover:bg-[#e8b78f] hover:text-[#173d36]">
                    <span>Lihat Seluruh Tempat</span>
                    <svg class="size-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </div>

            <!-- Bento / Grid Layout Destinasi -->
            @if ($featuredDestinations->isNotEmpty())
                @php
                    $primaryDestination = $featuredDestinations->first();
                    $secondaryDestinations = $featuredDestinations->slice(1);
                    $resolveDestinationImage = static fn (?string $image, string $fallback): string => match (true) {
                        blank($image) => $fallback,
                        str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/') => $image,
                        default => asset('storage/' . $image),
                    };
                    $buildDestinationPayload = static function ($destination, string $imageUrl): array {
                        $mapsUrl = ($destination->latitude && $destination->longitude)
                            ? 'https://www.google.com/maps/search/?api=1&query=' . $destination->latitude . ',' . $destination->longitude
                            : null;

                        return [
                            'type' => 'destination',
                            'badge' => $destination->category?->name ?? 'Destinasi Unggulan',
                            'eyebrow' => 'Destinasi Wisata Cirebon',
                            'title' => $destination->title,
                            'metaDateLabel' => 'Jenis Wisata',
                            'metaDate' => $destination->category?->name ?? 'Destinasi',
                            'metaLocationLabel' => 'Wilayah',
                            'metaLocation' => $destination->region ?: 'Cirebon',
                            'metaRegionLabel' => 'Status Kunjungan',
                            'metaRegion' => 'Terbuka untuk Pengunjung',
                            'excerpt' => $destination->excerpt,
                            'bodyHeading' => 'Tentang Destinasi & Rencana Kunjungan',
                            'body' => $destination->description,
                            'openingHours' => $destination->opening_hours,
                            'ticketInfo' => $destination->ticket_info,
                            'address' => $destination->address,
                            'facilities' => $destination->facilities,
                            'mapsUrl' => $mapsUrl,
                            'image' => $imageUrl,
                            'url' => route('public.destinations.index'),
                            'urlLabel' => 'Lihat Semua Destinasi',
                        ];
                    };
                    $primaryDestinationImage = $resolveDestinationImage($primaryDestination->image, 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1300&q=85');
                @endphp
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <button
                        type="button"
                        data-detail-trigger
                        data-detail="{{ json_encode($buildDestinationPayload($primaryDestination, $primaryDestinationImage)) }}"
                        class="group relative min-h-[420px] cursor-pointer overflow-hidden rounded-3xl bg-[#24574d] text-left shadow-2xl md:col-span-2"
                    >
                        <img src="{{ $primaryDestinationImage }}" alt="{{ $primaryDestination->title }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0e2521] via-[#173d36]/40 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-7 sm:p-10">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#d76642] px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-white shadow-sm">
                                {{ $primaryDestination->category?->name ?? 'Destinasi Unggulan' }}
                            </span>
                            <h3 class="mt-3 font-serif text-3xl font-bold text-[#fffaf2] sm:text-4xl group-hover:text-[#e8b78f] transition-colors">
                                {{ $primaryDestination->title }}
                            </h3>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#fffaf2]/80">
                                {{ $primaryDestination->excerpt ?: str($primaryDestination->description)->limit(140) }}
                            </p>
                        </div>
                    </button>

                    @if ($secondaryDestinations->isNotEmpty())
                        <div class="grid gap-6">
                            @foreach ($secondaryDestinations as $destination)
                                @php
                                    $fallback = $loop->first
                                        ? 'https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=900&q=85'
                                        : 'https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=900&q=85';
                                    $secondaryImage = $resolveDestinationImage($destination->image, $fallback);
                                @endphp
                                <button
                                    type="button"
                                    data-detail-trigger
                                    data-detail="{{ json_encode($buildDestinationPayload($destination, $secondaryImage)) }}"
                                    class="group relative min-h-[195px] cursor-pointer overflow-hidden rounded-3xl bg-[#c9a978] text-left shadow-lg"
                                >
                                    <img src="{{ $secondaryImage }}" alt="{{ $destination->title }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0e2521]/90 via-[#173d36]/30 to-transparent"></div>
                                    <div class="absolute bottom-5 left-5 right-5">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#e8b78f]">{{ $destination->category?->name ?? 'Destinasi' }}</span>
                                        <h3 class="font-serif text-xl font-bold text-[#fffaf2] group-hover:text-[#e8b78f] transition-colors">
                                            {{ $destination->title }}
                                        </h3>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- SECTION KULINER KHAS (DAPUR CIREBON) -->
    <section id="rasa" class="bg-[#f5efe5] py-20 sm:py-28">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-[1fr_0.9fr] lg:gap-16 lg:px-10">
            <!-- Visual Kuliner Banner -->
            <div class="relative overflow-hidden rounded-[2.5rem] bg-[#c9a978] shadow-2xl shadow-[#173d36]/15">
                <img src="{{ asset('images/foodsection.webp') }}" alt="Kuliner Tradisional Khas Cirebon" class="aspect-[4/3] w-full object-cover transition duration-700 hover:scale-105" loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/70 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 rounded-2xl bg-[#fffaf2]/95 p-5 shadow-lg backdrop-blur sm:bottom-8 sm:left-8 sm:right-auto sm:max-w-xs">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Kelezatan Melegenda</p>
                    <p class="mt-1 font-serif text-lg font-bold text-[#173d36]">Empal Gentong & Nasi Jamblang</p>
                    <p class="mt-1 text-xs text-[#5a7870]">Dimasak menggunakan kayu bakar asam dan dialasi daun jati.</p>
                </div>
            </div>

            <!-- Detail Kuliner Info -->
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                    <span class="h-0.5 w-6 bg-[#d76642]"></span>
                    Kekayaan Gastronomi
                </div>
                <h2 class="mt-4 font-serif text-3xl font-bold leading-tight tracking-tight text-[#173d36] sm:text-4xl lg:text-5xl">
                    Cita Rasa Otentik Warisan Leluhur
                </h2>
                <p class="mt-6 text-base leading-relaxed text-[#4b665f] sm:text-lg">
                    Cita rasa kuliner Cirebon adalah narasi kebudayaan. Gurihnya daging dalam kuali tanah liat Empal Gentong, wangi daun jati pembungkus Nasi Jamblang, hingga kesegaran saus gula aren asam Tahu Gejrot menanti para penikmat rasa.
                </p>

                <!-- List 3 Menu Ikonik -->
                <div class="mt-8 space-y-4">
                    <div class="flex items-start gap-4 rounded-xl border border-[#173d36]/10 bg-[#fffaf2] p-4 shadow-sm">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#d76642]/10 text-[#d76642] font-bold">1</span>
                        <div>
                            <h4 class="font-serif font-bold text-[#173d36]">Empal Gentong & Empal Asam</h4>
                            <p class="text-xs text-[#5a7870] mt-0.5">Kuah santan rempah bumbu kuning atau kuah asam segar belimbing wuluh.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 rounded-xl border border-[#173d36]/10 bg-[#fffaf2] p-4 shadow-sm">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#173d36]/10 text-[#173d36] font-bold">2</span>
                        <div>
                            <h4 class="font-serif font-bold text-[#173d36]">Nasi Jamblang (Sega Jamblang)</h4>
                            <p class="text-xs text-[#5a7870] mt-0.5">Ikon kuliner beralas daun jati dengan aneka lauk pauk sambal goreng cabai merah.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="{{ route('public.culinary.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#d76642] transition hover:text-[#a34b34]">
                        <span>Jelajahi Panduan Kuliner Selengkapnya</span>
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION AGENDA BUDAYA & EVENT -->
    <section id="agenda" class="border-t border-[#173d36]/10 bg-[#fffaf2] py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div>
                    <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                        <span class="h-0.5 w-6 bg-[#d76642]"></span>
                        Agenda & Perayaan
                    </div>
                    <h2 class="mt-4 font-serif text-3xl font-bold tracking-tight text-[#173d36] sm:text-4xl lg:text-5xl">
                        Aktivitas & Upacara Adat
                    </h2>
                </div>
                <a href="{{ route('public.articles.agenda') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#d76642] hover:text-[#173d36]">
                    <span>Lihat Kalender Agenda</span>
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </div>

            <!-- List Card Agenda -->
            <div class="mt-12 divide-y divide-[#173d36]/10 border-y border-[#173d36]/10">
                @forelse ($upcomingEvents as $event)
                    @php
                        $eventFallback = $loop->odd
                            ? 'https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=1200&q=85'
                            : 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1200&q=85';
                        $eventImage = match (true) {
                            blank($event->image) => $eventFallback,
                            str_starts_with($event->image, 'http://') || str_starts_with($event->image, 'https://') || str_starts_with($event->image, '/') => $event->image,
                            default => asset('storage/' . $event->image),
                        };
                        $eventPayload = [
                            'type' => 'event',
                            'badge' => 'Agenda & Perayaan',
                            'eyebrow' => $event->region ?: 'Budaya Cirebon',
                            'title' => $event->title,
                            'month' => $event->event_date->translatedFormat('M'),
                            'day' => $event->event_date->format('d'),
                            'metaDateLabel' => 'Tanggal & Waktu',
                            'metaDate' => $event->event_date->translatedFormat('l, d F Y · H:i') . ' WIB',
                            'metaLocationLabel' => 'Lokasi Acara',
                            'metaLocation' => $event->location ?: ($event->region ?: 'Cirebon'),
                            'metaRegionLabel' => 'Wilayah',
                            'metaRegion' => $event->region ?: 'Cirebon',
                            'bodyHeading' => 'Pengertian & Rangkaian Acara',
                            'body' => $event->description,
                            'image' => $eventImage,
                            'url' => route('public.articles.agenda'),
                            'urlLabel' => 'Lihat Semua Agenda & Berita',
                        ];
                    @endphp
                    <div
                        role="button"
                        tabindex="0"
                        data-detail-trigger
                        data-detail="{{ json_encode($eventPayload) }}"
                        class="group flex cursor-pointer flex-col justify-between gap-4 rounded-xl py-6 transition duration-200 hover:bg-[#f5efe5]/60 sm:flex-row sm:items-center sm:px-4"
                    >
                        <div class="flex items-center gap-4 sm:gap-6">
                            <div @class([
                                'flex size-14 shrink-0 flex-col items-center justify-center rounded-2xl text-[#fffaf2] transition-transform duration-200 group-hover:scale-105',
                                'bg-[#173d36]' => $loop->odd,
                                'bg-[#d76642]' => $loop->even,
                            ])>
                                <span class="text-[10px] uppercase font-bold {{ $loop->odd ? 'text-[#e8b78f]' : 'text-white/80' }}">{{ $event->event_date->translatedFormat('M') }}</span>
                                <span class="font-serif text-lg font-bold leading-none">{{ $event->event_date->format('d') }}</span>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex rounded-full bg-[#d76642]/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#d76642]">
                                        {{ $event->location ?: ($event->region ?: 'Agenda Cirebon') }}
                                    </span>
                                    <span class="text-xs font-medium text-[#5a7870]">
                                        {{ $event->event_date->translatedFormat('d M Y · H:i') }} WIB
                                    </span>
                                </div>
                                <h3 class="mt-1 font-serif text-xl font-bold text-[#173d36] transition group-hover:text-[#d76642]">
                                    {{ $event->title }}
                                </h3>
                                <p class="mt-1 line-clamp-2 text-xs text-[#5a7870]">{{ str($event->description)->limit(130) }}</p>
                            </div>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-[#173d36]/15 bg-white px-4 py-2 text-xs font-bold text-[#173d36] transition group-hover:border-[#d76642] group-hover:bg-[#d76642] group-hover:text-white sm:self-auto">
                            <span>Detail Acara</span>
                            <svg class="size-3.5 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                        </span>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-[#5a7870]">Belum ada agenda terjadwal saat ini.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
