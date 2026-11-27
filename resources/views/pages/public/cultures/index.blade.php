@extends('layouts.public')

@section('title', 'Budaya & Tradisi Cirebon — Jelajah Cirebon')

@section('content')
    <!-- Page Hero dengan ornamen khas Cirebon -->
    <x-public.page-hero
        eyebrow="Budaya & Kesenian Cirebon"
        title="Warisan Luhur Caruban Nagari yang Tetap Hidup."
        description="Mengenal keragaman karya cipta, filosofi kehidupan, kerajinan tangan adiluhung, hingga kesenian sakral peninggalan para leluhur Cirebon."
        image="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1000&q=85"
        badge="Warisan Budaya Cirebon"
    />

    <!-- Quick Category Pillars -->
    <section class="border-b border-[#173d36]/10 bg-[#fffaf2] py-8">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[#d76642]"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#173d36]">Kategori Budaya:</span>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="rounded-full bg-[#173d36] px-3 py-1.5 text-[#fffaf2]">Semua (6)</span>
                    <span class="rounded-full border border-[#173d36]/15 bg-[#f5efe5] px-3 py-1.5 text-[#173d36] transition hover:bg-[#d76642] hover:text-white">Batik & Kriya</span>
                    <span class="rounded-full border border-[#173d36]/15 bg-[#f5efe5] px-3 py-1.5 text-[#173d36] transition hover:bg-[#d76642] hover:text-white">Seni Pertunjukan</span>
                    <span class="rounded-full border border-[#173d36]/15 bg-[#f5efe5] px-3 py-1.5 text-[#173d36] transition hover:bg-[#d76642] hover:text-white">Peninggalan Keraton</span>
                    <span class="rounded-full border border-[#173d36]/15 bg-[#f5efe5] px-3 py-1.5 text-[#173d36] transition hover:bg-[#d76642] hover:text-white">Upacara Adat</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Grid Section -->
    <section class="bg-[#f5efe5] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <!-- Filter Bar Component -->
            <x-public.filter-bar placeholder="Cari batik, tari topeng, keraton, atau upacara adat..." />

            <!-- Card Grid -->
            <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <!-- 1. Batik Mega Mendung -->
                <x-public.content-card
                    title="Batik Mega Mendung"
                    category="Kerajinan & Seni Kriya"
                    meta="Kota & Kab. Cirebon"
                    description="Motif awan berlapis bergaya Tiongkok yang sarat filosofi kesabaran dan kesejukan jiwa dalam menghadapi ujian hidup."
                    image="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=900&q=85"
                    :href="route('public.cultures.show', 'batik-mega-mendung')"
                />

                <!-- 2. Tari Topeng Cirebon -->
                <x-public.content-card
                    title="Tari Topeng Cirebon"
                    category="Kesenian Tari"
                    meta="Tradisi Adiluhung"
                    description="Tarian klasik sakral dengan 5 karakter watak manusia (Panji, Samba, Rumyang, Tumenggung, dan Kelana)."
                    image="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=900&q=85"
                    :href="route('public.cultures.show', 'tari-topeng-cirebon')"
                />

                <!-- 3. Keraton Kasepuhan -->
                <x-public.content-card
                    title="Keraton Kasepuhan"
                    category="Peninggalan Sejarah"
                    meta="Kota Cirebon"
                    description="Keraton tertua di Cirebon yang didirikan tahun 1447 M oleh Pangeran Cakrabuana, menyimpan Kereta Singa Barong legendaris."
                    image="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=900&q=85"
                    :href="route('public.cultures.show', 'keraton-kasepuhan')"
                />

                <!-- 4. Tradisi Panjang Jimat -->
                <x-public.content-card
                    title="Upacara Tradisi Panjang Jimat"
                    category="Upacara Adat"
                    meta="Peringatan Maulid"
                    description="Ritual pencucian dan arak-arakan benda pusaka keraton setiap tanggal 12 Rabiul Awal (Muludan) yang sakral dan khidmat."
                    image="https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=900&q=85"
                    :href="route('public.cultures.show', 'panjang-jimat')"
                />

                <!-- 5. Seni Lukis Kaca Cirebon -->
                <x-public.content-card
                    title="Seni Lukis Kaca Tradisional"
                    category="Seni Kriya"
                    meta="Kesenian Khas"
                    description="Karya lukis terbalik di atas media kaca bernuansa kaligrafi Arab, pewayangan Cirebonan, dan ragam ornamen Mega Mendung."
                    image="https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=900&q=85"
                    :href="route('public.cultures.show', 'lukis-kaca-cirebon')"
                />

                <!-- 6. Kereta Singa Barong -->
                <x-public.content-card
                    title="Kereta Pusaka Singa Barong"
                    category="Pusaka Keraton"
                    meta="Keraton Kasepuhan"
                    description="Mahakarya kereta kencana abad ke-16 berwujud tiga gabungan satwa: gajah (Hindu), naga (Tiongkok), dan garuda berbelalai (Islam)."
                    image="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=900&q=85"
                    :href="route('public.cultures.show', 'kereta-singa-barong')"
                />
            </div>

            <!-- Cultural Quote Banner -->
            <div class="mt-16 overflow-hidden rounded-3xl border border-[#173d36]/15 bg-gradient-to-r from-[#173d36] to-[#24574d] p-8 sm:p-12 text-[#fffaf2] shadow-xl">
                <div class="grid items-center gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#e8b78f]">Filosofi Caruban Nagari</span>
                        <h3 class="mt-2 font-serif text-2xl font-bold sm:text-3xl leading-snug">
                            "Ingsun Titip Tajug Lan Fakir Miskin"
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#fffaf2]/75">
                            Wasiat luhur Kanjeng Sunan Gunung Jati untuk senantiasa merawat tempat ibadah (nilai spiritualitas) dan memelihara kepedulian sosial terhadap kaum yang lemah.
                        </p>
                    </div>
                    <div class="flex lg:justify-end">
                        <a href="{{ route('public.about') }}" class="inline-flex items-center gap-2 rounded-full bg-[#d76642] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md transition hover:bg-[#c45634]">
                            <span>Pelajari Sejarah Cirebon</span>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
