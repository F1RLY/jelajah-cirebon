<footer class="relative isolate overflow-hidden border-t border-[#fffaf2]/10 bg-[#173d36] text-[#fffaf2]">
    <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -bottom-56 -left-44 -z-10 hidden size-[34rem] -rotate-12 object-contain opacity-[0.10] mix-blend-screen lg:block">
    <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-40 top-12 -z-10 hidden size-80 rotate-12 object-contain opacity-[0.08] mix-blend-screen lg:block">

    <!-- Top Accent Bar: Megamendung Pattern & Tone Gradient -->
    <div class="relative z-10 h-1.5 w-full bg-gradient-to-r from-[#d76642] via-[#e8b78f] to-[#173d36]"></div>

    <!-- Main Footer Content -->
    <div class="relative z-10 mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:px-10 lg:py-16">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-5">
            <!-- Brand & Philosophy Column (2 spans) -->
            <div class="lg:col-span-2">
                <a href="{{ route('public.home') }}" class="group inline-flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center overflow-hidden rounded-full border border-[#e8b78f]/40 bg-[#fffaf2] shadow-sm transition-transform duration-300 group-hover:scale-105" aria-hidden="true">
                        <img src="{{ asset('images/icon.webp') }}" alt="" class="size-full object-cover">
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
            <p>&copy; {{ date('Y') }} Jelajah Cirebon &middot; Pelestarian budaya dan pariwisata lokal</p>
            <div class="flex items-center gap-4 text-[#e8b78f]/80">
                <span>Pelestarian Budaya</span>
                <span>&bull;</span>
                <span>Pariwisata Lokal</span>
            </div>
        </div>
    </div>
</footer>
