@extends('layouts.public')

@section('title', 'Agenda & Berita Cirebon — Jelajah Cirebon')

@php
    $resolveMedia = static fn (?string $image, string $fallback): string => match (true) {
        blank($image) => $fallback,
        str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/') => $image,
        default => asset('storage/' . $image),
    };
@endphp

@section('content')
    <!-- Page Hero dengan ornamen khas Cirebon -->
    <x-public.page-hero
        eyebrow="Agenda & Berita Cirebon"
        title="Kalender Perayaan, Upacara Adat & Kabar Budaya."
        description="Temukan jadwal tradisi seperti Panjang Jimat dan Pesta Laut Nadran lengkap dengan pengertiannya, serta baca kabar terbaru seputar pelestarian budaya dan wisata Cirebon."
        image="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1000&q=85"
        badge="Kalender & Warta Cirebon"
    />

    <!-- Bar Tab Switcher (Agenda / Berita) -->
    <section class="border-b border-[#173d36]/10 bg-[#fffaf2] py-6">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[#d76642]"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#173d36]">Tampilkan Informasi:</span>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <button type="button" data-tab-target="all" class="cursor-pointer rounded-full bg-[#173d36] px-4 py-2 text-[#fffaf2] transition">
                        Semua ({{ $events->total() + $articles->total() }})
                    </button>
                    <button type="button" data-tab-target="agenda" class="cursor-pointer rounded-full border border-[#173d36]/15 bg-[#f5efe5] px-4 py-2 text-[#173d36] transition hover:bg-[#d76642] hover:text-white hover:border-[#d76642]">
                        Agenda &amp; Perayaan ({{ $events->total() }})
                    </button>
                    <button type="button" data-tab-target="berita" class="cursor-pointer rounded-full border border-[#173d36]/15 bg-[#f5efe5] px-4 py-2 text-[#173d36] transition hover:bg-[#d76642] hover:text-white hover:border-[#d76642]">
                        Berita &amp; Cerita ({{ $articles->total() }})
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Konten Utama Agenda & Berita -->
    <section class="bg-[#f5efe5] py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <!-- Pencarian -->
            <x-public.filter-bar placeholder="Cari agenda tradisi (misal: Panjang Jimat), lokasi, atau berita..." :show-region="false" />

            <!-- BAGIAN 1: AGENDA & PERAYAAN (Gaya Home) -->
            <div id="section-agenda" class="mt-14">
                <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                            <span class="h-0.5 w-6 bg-[#d76642]"></span>
                            Agenda &amp; Perayaan
                        </div>
                        <h2 class="mt-3 font-serif text-3xl font-bold tracking-tight text-[#173d36] sm:text-4xl">
                            Aktivitas &amp; Upacara Adat
                        </h2>
                    </div>
                    <p class="text-xs font-medium text-[#5a7870]">
                        Klik acara untuk membaca pengertian dan detail lengkap tanpa pindah halaman
                    </p>
                </div>

                @if ($events->isNotEmpty())
                    <div class="divide-y divide-[#173d36]/10 rounded-3xl border border-[#173d36]/10 bg-[#fffaf2] p-3 shadow-sm sm:p-6">
                        @foreach ($events as $event)
                            @php
                                $eventFallback = $loop->odd
                                    ? 'https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=1200&q=85'
                                    : 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1200&q=85';
                                $eventImage = $resolveMedia($event->image, $eventFallback);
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
                                ];
                            @endphp
                            <div
                                role="button"
                                tabindex="0"
                                data-detail-trigger
                                data-detail="{{ json_encode($eventPayload) }}"
                                class="group flex cursor-pointer flex-col justify-between gap-4 rounded-2xl py-6 px-3 transition duration-200 hover:bg-[#f5efe5]/70 sm:flex-row sm:items-center sm:px-5"
                            >
                                <div class="flex items-start gap-4 sm:items-center sm:gap-6">
                                    <!-- Date Badge Bergaya Home -->
                                    <div @class([
                                        'flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl text-[#fffaf2] shadow-sm transition-transform duration-200 group-hover:scale-105',
                                        'bg-[#173d36]' => $loop->odd,
                                        'bg-[#d76642]' => $loop->even,
                                    ])>
                                        <span class="text-[10px] font-bold uppercase tracking-wider {{ $loop->odd ? 'text-[#e8b78f]' : 'text-white/85' }}">
                                            {{ $event->event_date->translatedFormat('M') }}
                                        </span>
                                        <span class="font-serif text-xl font-bold leading-none mt-0.5">
                                            {{ $event->event_date->format('d') }}
                                        </span>
                                    </div>

                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex rounded-full bg-[#d76642]/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#d76642]">
                                                {{ $event->location ?: ($event->region ?: 'Agenda Cirebon') }}
                                            </span>
                                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#5a7870]">
                                                <svg class="size-3.5 text-[#d76642]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                {{ $event->event_date->translatedFormat('d M Y · H:i') }} WIB
                                            </span>
                                        </div>

                                        <h3 class="mt-1.5 font-serif text-xl font-bold text-[#173d36] transition group-hover:text-[#d76642] sm:text-2xl">
                                            {{ $event->title }}
                                        </h3>

                                        <p class="mt-1 line-clamp-2 max-w-2xl text-xs leading-relaxed text-[#5a7870] sm:text-sm">
                                            {{ $event->description }}
                                        </p>
                                    </div>
                                </div>

                                <span class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-full border border-[#173d36]/15 bg-white px-5 py-2.5 text-xs font-bold text-[#173d36] shadow-sm transition group-hover:border-[#d76642] group-hover:bg-[#d76642] group-hover:text-white sm:self-auto">
                                    <span>Detail Acara</span>
                                    <svg class="size-3.5 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @if ($events->hasPages())
                        <div class="mt-8">
                            {{ $events->links() }}
                        </div>
                    @endif
                @else
                    <div class="rounded-3xl border border-[#173d36]/10 bg-[#fffaf2] p-12 text-center shadow-sm">
                        <p class="font-serif text-2xl font-bold text-[#173d36]">Belum ada agenda terjadwal</p>
                        <p class="mt-2 text-sm text-[#4b665f]">Agenda dan perayaan budaya Cirebon akan muncul di sini.</p>
                    </div>
                @endif
            </div>

            <!-- BAGIAN 2: BERITA & CERITA CIREBON -->
            <div id="section-berita" class="mt-20 border-t border-[#173d36]/10 pt-16">
                <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                            <span class="h-0.5 w-6 bg-[#d76642]"></span>
                            Warta &amp; Cerita
                        </div>
                        <h2 class="mt-3 font-serif text-3xl font-bold tracking-tight text-[#173d36] sm:text-4xl">
                            Berita Budaya &amp; Pariwisata
                        </h2>
                    </div>
                    <p class="text-xs font-medium text-[#5a7870]">
                        Klik berita untuk membaca isi lengkap melalui popup
                    </p>
                </div>

                @if ($articles->isNotEmpty())
                    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($articles as $article)
                            @php
                                $articleImage = $resolveMedia($article->image, 'https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=1200&q=85');
                                $publishedLabel = $article->published_at?->translatedFormat('d M Y') ?? 'Terbaru';
                                $articlePayload = [
                                    'type' => 'article',
                                    'badge' => 'Berita & Cerita',
                                    'eyebrow' => 'Warta Caruban Nagari',
                                    'title' => $article->title,
                                    'metaDateLabel' => 'Tanggal Terbit',
                                    'metaDate' => $article->published_at?->translatedFormat('d F Y') ?? '-',
                                    'metaLocationLabel' => 'Rubrik',
                                    'metaLocation' => 'Budaya & Wisata',
                                    'metaRegionLabel' => 'Wilayah',
                                    'metaRegion' => 'Cirebon',
                                    'excerpt' => $article->excerpt,
                                    'bodyHeading' => 'Isi Berita Lengkap',
                                    'body' => $article->content,
                                    'image' => $articleImage,
                                    'url' => route('public.articles.show', $article->slug),
                                    'urlLabel' => 'Buka Tautan Artikel',
                                ];
                            @endphp
                            <button
                                type="button"
                                data-detail-trigger
                                data-detail="{{ json_encode($articlePayload) }}"
                                class="group flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] text-left shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#d76642]/40 hover:shadow-xl hover:shadow-[#173d36]/10"
                            >
                                <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#c9a978]">
                                    <img src="{{ $articleImage }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/55 via-transparent to-transparent"></div>

                                    <div class="absolute top-3 left-3">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#173d36]/90 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#e8b78f] shadow-sm backdrop-blur">
                                            Berita
                                        </span>
                                    </div>

                                    <div class="absolute bottom-3 left-3">
                                        <span class="inline-flex items-center gap-1 rounded-md bg-[#fffaf2]/90 px-2.5 py-0.5 text-[11px] font-semibold text-[#173d36] backdrop-blur">
                                            <svg class="size-3 text-[#d76642]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                            {{ $publishedLabel }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-1 flex-col justify-between p-6">
                                    <div>
                                        <h3 class="line-clamp-2 font-serif text-2xl font-bold text-[#173d36] transition group-hover:text-[#d76642]">
                                            {{ $article->title }}
                                        </h3>
                                        <p class="mt-2.5 line-clamp-2 text-sm leading-relaxed text-[#4b665f]">
                                            {{ $article->excerpt ?: str($article->content)->limit(140) }}
                                        </p>
                                    </div>

                                    <div class="mt-5 flex items-center justify-between border-t border-[#173d36]/10 pt-4 text-xs font-bold uppercase tracking-wider text-[#d76642] transition group-hover:text-[#a34b34]">
                                        <span>Baca Selengkapnya</span>
                                        <span class="flex size-7 items-center justify-center rounded-full bg-[#d76642]/10 transition-transform duration-200 group-hover:translate-x-1 group-hover:bg-[#d76642] group-hover:text-white">
                                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                        </span>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    @if ($articles->hasPages())
                        <div class="mt-10">
                            {{ $articles->links() }}
                        </div>
                    @endif
                @else
                    <div class="rounded-3xl border border-[#173d36]/10 bg-[#fffaf2] p-12 text-center shadow-sm">
                        <p class="font-serif text-2xl font-bold text-[#173d36]">Belum ada berita ditemukan</p>
                        <p class="mt-2 text-sm text-[#4b665f]">Berita budaya dan pariwisata Cirebon akan tampil di sini.</p>
                    </div>
                @endif
            </div>

            <!-- Catatan Informasi Pengunjung -->
            <div class="mt-16 flex items-start gap-4 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 text-sm text-[#4b665f] shadow-sm">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#d76642]/10 text-[#d76642]">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                </span>
                <div>
                    <h4 class="font-serif font-bold text-[#173d36]">Informasi untuk Wisatawan</h4>
                    <p class="mt-1 text-xs leading-relaxed text-[#5a7870]">
                        Sebagian agenda adat keraton (seperti Tradisi Panjang Jimat) mengikuti penanggalan kalender Hijriah / Jawa Keraton. Pengunjung diimbau menjaga ketertiban dan mengenakan pakaian sopan saat menghadiri prosesi sakral.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
