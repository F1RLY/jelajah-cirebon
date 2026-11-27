@extends('layouts.public')

@section('title', 'Batik Mega Mendung — Ragam Budaya Jelajah Cirebon')

@section('content')
    <!-- Breadcrumb & Detail Header Section -->
    <section class="border-b border-[#173d36]/10 bg-gradient-to-b from-[#f9f5ee] to-[#fffaf2] py-10 sm:py-16">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <!-- Back Navigation Breadcrumb -->
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#a34b34]">
                <a href="{{ route('public.cultures.index') }}" class="inline-flex items-center gap-1.5 transition hover:text-[#173d36]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Kembali ke Budaya</span>
                </a>
                <span>&bull;</span>
                <span class="text-[#5a7870]">Kerajinan & Kriya</span>
            </div>

            <!-- Detail Grid Layout -->
            <div class="mt-8 grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <!-- Visual Showcase Card -->
                <div class="relative">
                    <div class="overflow-hidden rounded-3xl border-4 border-[#fffaf2] bg-[#c9a978] shadow-2xl shadow-[#173d36]/15">
                        <img src="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1300&q=85" alt="Kain Batik Mega Mendung Khas Cirebon" class="aspect-[4/3] h-full w-full object-cover transition duration-700 hover:scale-105" loading="eager">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/50 via-transparent to-transparent"></div>
                    </div>

                    <!-- Floating Cultural Badge -->
                    <div class="absolute -bottom-5 -right-3 sm:right-6 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-4 shadow-xl backdrop-blur">
                        <div class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-[#d76642] text-white">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                            </span>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Status Warisan</p>
                                <p class="font-serif text-sm font-bold text-[#173d36]">Warisan Budaya Takbenda</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Text & Quick Facts -->
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-[#d76642]/30 bg-[#fffaf2] px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[#a34b34]">
                        <span class="size-2 rounded-full bg-[#d76642]"></span>
                        Mahakarya Seni Kriya Pesisir
                    </div>

                    <h1 class="mt-4 font-serif text-4xl font-bold leading-tight text-[#173d36] sm:text-5xl">
                        Batik Mega Mendung
                    </h1>

                    <p class="mt-5 text-base leading-relaxed text-[#4b665f] sm:text-lg">
                        Motif awan berlapis dengan garis lekukan lancip yang tegas dan perpaduan gradasi warna yang menawan. Mega Mendung menjadi ikon identitas kultural Cirebon yang diakui secara luas di tingkat nasional maupun internasional.
                    </p>

                    <!-- Quick Facts Grid -->
                    <dl class="mt-8 grid grid-cols-2 gap-4 border-t border-[#173d36]/10 pt-6">
                        <div class="rounded-xl border border-[#173d36]/10 bg-[#f5efe5]/70 p-4">
                            <dt class="text-xs font-semibold text-[#5a7870] uppercase tracking-wider">Kategori Warisan</dt>
                            <dd class="mt-1 font-serif text-lg font-bold text-[#173d36]">Kriya Batik Tradisional</dd>
                        </div>
                        <div class="rounded-xl border border-[#173d36]/10 bg-[#f5efe5]/70 p-4">
                            <dt class="text-xs font-semibold text-[#5a7870] uppercase tracking-wider">Pusat Kerajinan</dt>
                            <dd class="mt-1 font-serif text-lg font-bold text-[#173d36]">Desa Trusmi, Kab. Cirebon</dd>
                        </div>
                        <div class="rounded-xl border border-[#173d36]/10 bg-[#f5efe5]/70 p-4">
                            <dt class="text-xs font-semibold text-[#5a7870] uppercase tracking-wider">Pengaruh Budaya</dt>
                            <dd class="mt-1 font-serif text-lg font-bold text-[#173d36]">Tionghoa & Caruban</dd>
                        </div>
                        <div class="rounded-xl border border-[#173d36]/10 bg-[#f5efe5]/70 p-4">
                            <dt class="text-xs font-semibold text-[#5a7870] uppercase tracking-wider">Filosofi Makna</dt>
                            <dd class="mt-1 font-serif text-lg font-bold text-[#173d36]">Kesejukan & Kesabaran</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <!-- Narrative & Philosophical Context Section -->
    <section class="bg-[#f5efe5] py-16 sm:py-24">
        <div class="mx-auto max-w-4xl px-5 sm:px-8">
            <div class="rounded-3xl border border-[#173d36]/10 bg-[#fffaf2] p-8 sm:p-12 shadow-sm">
                <span class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">Kajian Budaya</span>
                <h2 class="mt-2 font-serif text-3xl font-bold text-[#173d36] sm:text-4xl">
                    Sejarah & Makna Filosofis
                </h2>

                <div class="mt-6 space-y-5 text-base leading-relaxed text-[#4b665f]">
                    <p>
                        Kehadiran motif <strong>Mega Mendung</strong> berakar dari sejarah pernikahan Kanjeng Sunan Gunung Jati dengan Putri Ong Tien (Nyai Rara Semanding) dari Dinasti Ming pada abad ke-15. Masuknya pengaruh seni ornamen Tiongkok berpadu secara serasi dengan seni ukir dan batik keraton lokal Cirebon.
                    </p>
                    <p>
                        Secara harafiah, <em>Mega</em> berarti awan yang luas dan <em>Mendung</em> bermakna langit mendung pembawa hujan yang menyejukkan bumi. Garis awan yang bergradasi—biasanya terdiri dari lima hingga tujuh tingkatan warna dari gelap ke terang—menggambarkan tahapan kematangan spiritual dan kesabaran manusia dalam menahan amarah.
                    </p>
                    <p>
                        Hingga kini, para pengrajin di sentra Batik Trusmi terus merawat teknik membatik cap dan tulis dengan motif pakem ini, sembari terus berinovasi dalam ragam warna modern yang digemari lintas generasi.
                    </p>
                </div>

                <!-- Callout Box -->
                <div class="mt-10 rounded-2xl border-l-4 border-[#d76642] bg-[#f5efe5] p-5">
                    <h3 class="font-serif text-lg font-bold text-[#173d36]">Fakta Unik: Tujuh Tingkat Warna</h3>
                    <p class="mt-1 text-sm text-[#4b665f] leading-relaxed">
                        Kain Mega Mendung pakem keraton menggunakan 7 tingkatan warna gradasi yang melambangkan 7 lapis langit, 7 lapis bumi, dan 7 hari dalam sepekan kehidupan manusia di dunia.
                    </p>
                </div>

                <!-- Action Button -->
                <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-[#173d36]/10 pt-6">
                    <a href="{{ route('public.cultures.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#d76642] transition hover:text-[#173d36]">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
                        <span>Lihat Budaya Cirebon Lainnya</span>
                    </a>
                    <a href="{{ route('public.destinations.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#173d36] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#fffaf2] shadow-sm transition hover:bg-[#24574d]">
                        <span>Kunjungi Sentra Batik Trusmi</span>
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
