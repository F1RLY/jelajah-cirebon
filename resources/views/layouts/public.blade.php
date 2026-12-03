<!DOCTYPE html>
<html lang="id" data-type="place" data-radius="soft">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Jelajah Cirebon — ruang digital untuk mengenal budaya, kuliner, dan destinasi Cirebon.">
        <meta name="site-kind" content="place">
        <meta name="page-type" content="place">
        <meta name="theme-color" content="#173d36">
        <link rel="icon" href="{{ asset('images/icon.webp') }}" type="image/webp">
        <title>@yield('title', 'Jelajah Cirebon')</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#f5efe5] text-[#173d36] antialiased selection:bg-[#d76642] selection:text-white">
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-[#173d36] focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white">
            Lewati ke konten utama
        </a>

        @include('partials.public.header')

        <main id="konten">
            @yield('content')
        </main>

        @include('partials.public.footer')

        <!-- Popup Detail Modal (Semua Kategori: Agenda, Berita, Wisata, Kuliner, Budaya) -->
        <div id="detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-8 md:p-12 lg:p-16" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
            <div data-modal-close class="fixed inset-0 bg-[#102924]/75 backdrop-blur-sm opacity-0 transition-opacity duration-200"></div>

            <div id="detail-modal-panel" class="relative z-10 flex max-h-[calc(100vh-2rem)] w-full max-w-5xl scale-95 flex-col overflow-hidden rounded-3xl border border-[#173d36]/15 bg-[#fffaf2] opacity-0 shadow-2xl transition-all duration-200 sm:max-h-[calc(100vh-4rem)] md:max-h-[calc(100vh-6rem)] lg:max-h-[calc(100vh-8rem)]">
                <div class="h-2 w-full shrink-0 cirebon-batik-trim"></div>

                <button type="button" data-modal-close aria-label="Tutup popup detail" class="absolute right-4 top-5 z-20 flex size-10 cursor-pointer items-center justify-center rounded-full border border-[#173d36]/15 bg-[#fffaf2]/95 text-[#173d36] shadow-md backdrop-blur transition hover:border-[#d76642] hover:bg-[#d76642] hover:text-white sm:right-6 sm:top-6">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>

                <div class="overflow-y-auto p-5 sm:p-8 lg:p-10">
                    <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:items-start">
                        <!-- Kolom Kiri: Gambar & Kartu Info -->
                        <div class="space-y-5">
                            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-2xl border-2 border-[#173d36]/10 bg-[#c9a978] shadow-lg">
                                <img id="detail-modal-image" src="" alt="" class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/75 via-[#173d36]/10 to-transparent"></div>
                                <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center gap-2">
                                    <span id="detail-modal-badge" class="inline-flex items-center gap-1.5 rounded-full bg-[#d76642] px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-sm"></span>
                                </div>
                            </div>

                            <div id="detail-modal-meta-grid" class="grid gap-3 sm:grid-cols-3 lg:grid-cols-2">
                                <div class="rounded-2xl border border-[#173d36]/10 bg-[#f5efe5]/80 p-3.5">
                                    <span id="detail-modal-meta-date-label" class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Tanggal</span>
                                    <span id="detail-modal-meta-date" class="mt-1 block text-xs font-bold text-[#173d36]"></span>
                                </div>
                                <div class="rounded-2xl border border-[#173d36]/10 bg-[#f5efe5]/80 p-3.5">
                                    <span id="detail-modal-meta-location-label" class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Lokasi</span>
                                    <span id="detail-modal-meta-location" class="mt-1 block text-xs font-bold text-[#173d36]"></span>
                                </div>
                                <div class="rounded-2xl border border-[#173d36]/10 bg-[#f5efe5]/80 p-3.5 sm:col-span-1 lg:col-span-2">
                                    <span id="detail-modal-meta-region-label" class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Wilayah</span>
                                    <span id="detail-modal-meta-region" class="mt-1 block text-xs font-bold text-[#173d36]"></span>
                                </div>
                            </div>

                            <!-- Info Tambahan Khusus Destinasi Wisata (Jam Buka, Tiket, Alamat, Peta) -->
                            <div id="detail-modal-extra-box" class="hidden space-y-3 rounded-2xl border border-[#173d36]/10 bg-[#f5efe5]/60 p-4">
                                <div id="detail-modal-extra-hours-wrap" class="hidden">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Jam Operasional</span>
                                    <span id="detail-modal-extra-hours" class="mt-0.5 block text-xs font-semibold text-[#173d36]"></span>
                                </div>
                                <div id="detail-modal-extra-ticket-wrap" class="hidden border-t border-[#173d36]/10 pt-2.5">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Informasi Tiket</span>
                                    <span id="detail-modal-extra-ticket" class="mt-0.5 block text-xs font-semibold text-[#173d36]"></span>
                                </div>
                                <div id="detail-modal-extra-address-wrap" class="hidden border-t border-[#173d36]/10 pt-2.5">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Alamat</span>
                                    <span id="detail-modal-extra-address" class="mt-0.5 block text-xs leading-relaxed text-[#43635b]"></span>
                                </div>
                                <a id="detail-modal-maps-link" href="#" target="_blank" rel="noopener noreferrer" data-maps-navigate class="hidden w-full items-center justify-center gap-2 rounded-xl bg-[#173d36] px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-[#fffaf2] transition hover:bg-[#d76642]">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span data-maps-label>Arahkan ke Google Maps</span>
                                </a>
                                <p id="detail-modal-maps-notice" data-maps-notice class="hidden rounded-xl border border-[#d76642]/30 bg-[#d76642]/10 px-3 py-2 text-[11px] leading-relaxed text-[#a34b34]"></p>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Judul, Ringkasan & Pengertian Lengkap -->
                        <div class="lg:pr-6">
                            <div class="flex items-start gap-4">
                                <div id="detail-modal-date-box" class="hidden size-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-[#173d36] text-[#fffaf2] shadow-sm">
                                    <span id="detail-modal-date-month" class="text-[10px] font-bold uppercase tracking-wider text-[#e8b78f]"></span>
                                    <span id="detail-modal-date-day" class="mt-0.5 font-serif text-2xl font-bold leading-none"></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p id="detail-modal-eyebrow" class="text-xs font-bold uppercase tracking-[0.2em] text-[#a34b34]"></p>
                                    <h2 id="detail-modal-title" class="mt-1.5 font-serif text-2xl font-bold leading-snug text-[#173d36] sm:text-3xl lg:text-4xl"></h2>
                                </div>
                            </div>

                            <div id="detail-modal-excerpt-box" class="mt-6 hidden rounded-2xl border-l-4 border-[#d76642] bg-[#f5efe5] p-4 sm:p-5">
                                <p id="detail-modal-excerpt" class="text-sm font-medium leading-relaxed text-[#173d36] sm:text-base"></p>
                            </div>

                            <div class="mt-6">
                                <h3 id="detail-modal-body-heading" class="text-xs font-bold uppercase tracking-[0.2em] text-[#a34b34]">Pengertian &amp; Penjelasan</h3>
                                <div id="detail-modal-body" class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#43635b] sm:text-base sm:leading-7"></div>
                            </div>

                            <div id="detail-modal-facilities-box" class="mt-6 hidden rounded-2xl border border-[#173d36]/10 bg-[#f5efe5]/70 p-4">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#a34b34]">Fasilitas Tersedia</span>
                                <p id="detail-modal-facilities" class="mt-1 text-sm leading-relaxed text-[#43635b]"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex shrink-0 flex-wrap items-center justify-between gap-3 border-t border-[#173d36]/10 bg-[#f5efe5]/80 px-6 py-4 sm:px-8">
                    <a id="detail-modal-link" href="#" class="hidden items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#d76642] transition hover:text-[#173d36]">
                        <span id="detail-modal-link-label">Lihat selengkapnya</span>
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                    <button type="button" data-modal-close class="ml-auto cursor-pointer rounded-full bg-[#173d36] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-[#fffaf2] transition hover:bg-[#d76642]">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Popup Konfirmasi Izin Lokasi Google Maps -->
        <div id="maps-permission-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="maps-permission-title">
            <div data-maps-modal-close class="fixed inset-0 bg-[#0e2521]/75 backdrop-blur-sm"></div>
            <div class="relative z-10 w-full max-w-md overflow-hidden rounded-3xl border border-[#173d36]/15 bg-[#fffaf2] p-6 shadow-2xl sm:p-7">
                <button type="button" data-maps-modal-close aria-label="Tutup peringatan" class="absolute right-4 top-4 inline-flex size-8 cursor-pointer items-center justify-center rounded-full border border-[#173d36]/15 bg-[#f5efe5] text-[#173d36] transition hover:bg-[#d76642] hover:text-white">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
                <div class="inline-flex size-12 items-center justify-center rounded-2xl bg-[#d76642]/15 text-[#d76642]">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <h3 id="maps-permission-title" class="mt-4 font-serif text-2xl font-bold text-[#173d36]">
                    Izin Lokasi Tidak Diaktifkan
                </h3>
                <p id="maps-permission-message" class="mt-2.5 text-sm leading-relaxed text-[#4b665f]">
                    Kami tidak dapat mengarahkan rute otomatis dari lokasi Anda saat ini. Jika Anda melanjutkan, Google Maps hanya akan menampilkan titik lokasi tujuan.
                </p>
                <p id="maps-permission-hint" class="mt-3 hidden rounded-xl border border-[#d76642]/30 bg-[#d76642]/10 px-3.5 py-2.5 text-xs leading-relaxed text-[#a34b34]">
                    Browser masih memblokir akses lokasi. Untuk mengizinkannya kembali, klik ikon gembok/pengaturan di sebelah kiri alamat URL lalu aktifkan izin <strong>Lokasi</strong>, kemudian klik <strong>Batal</strong> untuk mencoba lagi.
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
                    <button type="button" id="maps-permission-retry" class="cursor-pointer rounded-full border border-[#173d36]/20 bg-[#f5efe5] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#173d36] transition hover:border-[#173d36]/40 hover:bg-[#ebe1d1]">
                        Batal &amp; Minta Izin Lagi
                    </button>
                    <a id="maps-permission-continue" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-[#173d36] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#fffaf2] transition hover:bg-[#d76642]">
                        Lanjutkan ke Maps
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>
