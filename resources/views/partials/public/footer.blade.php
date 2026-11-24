<footer class="border-t border-[#fffaf2]/10 bg-[#173d36] text-[#fffaf2]">
    <!-- Top Accent Bar: Megamendung Pattern & Tone Gradient -->
    <div class="h-1.5 w-full bg-gradient-to-r from-[#d76642] via-[#e8b78f] to-[#173d36]"></div>

    <!-- Main Footer Content -->
    <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:px-10 lg:py-16">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-5">
            <!-- Brand & Philosophy Column (2 spans) -->
            <div class="lg:col-span-2">
                <a href="{{ route('public.home') }}" class="group inline-flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-gradient-to-br from-[#d76642] to-[#b34726] p-2 text-[#fffaf2] shadow-sm transition-transform duration-300 group-hover:scale-105" aria-hidden="true">
                        <!-- Megamendung Motif Cloud SVG -->
                        <svg viewBox="0 0 32 32" fill="none" class="size-6 text-[#fffaf2]" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 21c-2.2 0-4-1.8-4-4 0-2 1.5-3.7 3.5-4 .7-3.5 3.8-6 7.5-6 3.1 0 5.8 1.8 6.9 4.5 1-.5 2.1-.8 3.3-.8 3.5 0 6.3 2.7 6.7 6.1 1.2.7 2.1 2 2.1 3.5 0 2.2-1.8 4-4 4H6z" fill="currentColor" fill-opacity="0.25" stroke-width="1.8"/>
                            <path d="M9 19c-.8 0-1.5-.7-1.5-1.5S8.2 16 9 16c.3 0 .6.1.8.3.4-1.3 1.6-2.3 3.1-2.3 1.3 0 2.4.7 2.9 1.8.4-.2.8-.3 1.3-.3 1.4 0 2.5 1.1 2.5 2.5 0 .4-.1.7-.3 1H9z" stroke="currentColor" stroke-width="1.4"/>
                        </svg>
                    </span>
                    <div>
                        <span class="block font-serif text-2xl font-bold tracking-tight text-[#fffaf2]">Jelajah Cirebon</span>
                        <span class="block text-[10px] font-bold uppercase tracking-[0.25em] text-[#e8b78f]">Caruban Nagari Digital</span>
                    </div>
                </a>

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-[#fffaf2]/70">
                    Pusat eksplorasi digital budaya, sejarah, kuliner, dan destinasi pariwisata Cirebon. Merawat dan mengenalkan warisan leluhur untuk generasi masa depan.
                </p>

                <!-- Cultural Tagline Badge -->
                <div class="mt-5 inline-flex items-center gap-2 rounded-lg border border-[#fffaf2]/10 bg-white/5 px-3 py-1.5 text-xs text-[#e8b78f]">
                    <span class="size-1.5 rounded-full bg-[#d76642]"></span>
                    <span>Kota Wali &middot; Pesisir Pantura Jawa Barat</span>
                </div>
            </div>

            <!-- Col 1: Eksplorasi Cirebon -->
            <div>
                <h3 class="font-serif text-base font-bold text-[#e8b78f] uppercase tracking-wider text-xs">Eksplorasi</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-[#fffaf2]/80">
                    <li>
                        <a href="{{ route('public.cultures.index') }}" class="transition hover:text-[#e8b78f] hover:translate-x-0.5 inline-flex items-center gap-1.5">
                            <span class="text-xs text-[#d76642]">&rsaquo;</span> Budaya & Tradisi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.destinations.index') }}" class="transition hover:text-[#e8b78f] hover:translate-x-0.5 inline-flex items-center gap-1.5">
                            <span class="text-xs text-[#d76642]">&rsaquo;</span> Destinasi Wisata
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.culinary.index') }}" class="transition hover:text-[#e8b78f] hover:translate-x-0.5 inline-flex items-center gap-1.5">
                            <span class="text-xs text-[#d76642]">&rsaquo;</span> Kuliner Legendaris
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.articles.agenda') }}" class="transition hover:text-[#e8b78f] hover:translate-x-0.5 inline-flex items-center gap-1.5">
                            <span class="text-xs text-[#d76642]">&rsaquo;</span> Kalender Acara
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Col 2: Warisan Utama -->
            <div>
                <h3 class="font-serif text-base font-bold text-[#e8b78f] uppercase tracking-wider text-xs">Ikon Daerah</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-[#fffaf2]/80">
                    <li><span class="text-[#fffaf2]/90 font-medium">Batik Trusmi</span></li>
                    <li><span class="text-[#fffaf2]/90 font-medium">Keraton Kasepuhan</span></li>
                    <li><span class="text-[#fffaf2]/90 font-medium">Tari Topeng Cirebon</span></li>
                    <li><span class="text-[#fffaf2]/90 font-medium">Empal Gentong H. Apud</span></li>
                    <li><span class="text-[#fffaf2]/90 font-medium">Gua Sunyaragi</span></li>
                </ul>
            </div>

            <!-- Col 3: Informasi & Tautan -->
            <div>
                <h3 class="font-serif text-base font-bold text-[#e8b78f] uppercase tracking-wider text-xs">Informasi</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-[#fffaf2]/80">
                    <li>
                        <a href="{{ route('public.about') }}" class="transition hover:text-[#e8b78f] hover:translate-x-0.5 inline-flex items-center gap-1.5">
                            <span class="text-xs text-[#d76642]">&rsaquo;</span> Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.articles.index') }}" class="transition hover:text-[#e8b78f] hover:translate-x-0.5 inline-flex items-center gap-1.5">
                            <span class="text-xs text-[#d76642]">&rsaquo;</span> Warta & Artikel
                        </a>
                    </li>
                    <li>
                        <span class="inline-flex items-center gap-1 text-xs text-[#fffaf2]/50 mt-1">
                            Kota & Kab. Cirebon, Jawa Barat
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright & Credit Strip -->
    <div class="border-t border-[#fffaf2]/10 bg-black/15">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-5 py-5 sm:flex-row sm:px-8 lg:px-10 text-xs text-[#fffaf2]/50">
            <p>&copy; {{ date('Y') }} Jelajah Cirebon &middot; Dikembangkan oleh saya</p>
            <div class="flex items-center gap-4 text-[#e8b78f]/80">
                <span>Pelestarian Budaya</span>
                <span>&bull;</span>
                <span>Pariwisata Lokal</span>
            </div>
        </div>
    </div>
</footer>
