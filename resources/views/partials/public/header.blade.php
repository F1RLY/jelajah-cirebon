<header class="sticky top-0 z-30 border-b border-[#173d36]/15 bg-[#173d36] text-[#fffaf2] shadow-md transition-all">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-3.5 sm:px-8 lg:px-10">
        <!-- Brand Logo & Megamendung Icon Badge -->
        <a href="{{ route('public.home') }}" class="group flex shrink-0 items-center gap-3" aria-label="Jelajah Cirebon, kembali ke beranda">
            <span class="relative flex size-11 items-center justify-center rounded-xl bg-gradient-to-br from-[#d76642] to-[#b34726] p-2 text-[#fffaf2] shadow-sm transition-transform duration-300 group-hover:scale-105" aria-hidden="true">
                <!-- Megamendung Cloud Motif SVG -->
                <svg viewBox="0 0 32 32" fill="none" class="size-6 text-[#fffaf2]" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 21c-2.2 0-4-1.8-4-4 0-2 1.5-3.7 3.5-4 .7-3.5 3.8-6 7.5-6 3.1 0 5.8 1.8 6.9 4.5 1-.5 2.1-.8 3.3-.8 3.5 0 6.3 2.7 6.7 6.1 1.2.7 2.1 2 2.1 3.5 0 2.2-1.8 4-4 4H6z" fill="currentColor" fill-opacity="0.25" stroke-width="1.8"/>
                    <path d="M9 19c-.8 0-1.5-.7-1.5-1.5S8.2 16 9 16c.3 0 .6.1.8.3.4-1.3 1.6-2.3 3.1-2.3 1.3 0 2.4.7 2.9 1.8.4-.2.8-.3 1.3-.3 1.4 0 2.5 1.1 2.5 2.5 0 .4-.1.7-.3 1H9z" stroke="currentColor" stroke-width="1.4"/>
                </svg>
            </span>
            <span>
                <span class="block font-serif text-xl font-bold tracking-tight text-[#fffaf2]">Jelajah</span>
                <span class="mt-0.5 block text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#e8b78f]">Cirebon</span>
            </span>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden items-center gap-1 text-sm font-medium text-[#fffaf2]/85 lg:flex" aria-label="Navigasi utama">
            <a href="{{ route('public.home') }}" class="rounded-lg px-3.5 py-2 transition-colors hover:bg-white/10 hover:text-white {{ request()->routeIs('public.home') ? 'bg-white/10 font-semibold text-[#e8b78f]' : '' }}">Beranda</a>
            <a href="{{ route('public.cultures.index') }}" class="rounded-lg px-3.5 py-2 transition-colors hover:bg-white/10 hover:text-white {{ request()->routeIs('public.cultures.*') ? 'bg-white/10 font-semibold text-[#e8b78f]' : '' }}">Budaya</a>
            <a href="{{ route('public.destinations.index') }}" class="rounded-lg px-3.5 py-2 transition-colors hover:bg-white/10 hover:text-white {{ request()->routeIs('public.destinations.*') ? 'bg-white/10 font-semibold text-[#e8b78f]' : '' }}">Wisata</a>
            <a href="{{ route('public.culinary.index') }}" class="rounded-lg px-3.5 py-2 transition-colors hover:bg-white/10 hover:text-white {{ request()->routeIs('public.culinary.*') ? 'bg-white/10 font-semibold text-[#e8b78f]' : '' }}">Kuliner</a>
            <a href="{{ route('public.articles.agenda') }}" class="rounded-lg px-3.5 py-2 transition-colors hover:bg-white/10 hover:text-white {{ request()->routeIs('public.articles.*') ? 'bg-white/10 font-semibold text-[#e8b78f]' : '' }}">Agenda & Berita</a>
            <a href="{{ route('public.about') }}" class="rounded-lg px-3.5 py-2 transition-colors hover:bg-white/10 hover:text-white {{ request()->routeIs('public.about') ? 'bg-white/10 font-semibold text-[#e8b78f]' : '' }}">Tentang Cirebon</a>
        </nav>

        <!-- Right Action Button & Mobile Menu -->
        <div class="flex items-center gap-3">
            <a href="{{ route('public.destinations.index') }}" class="hidden items-center gap-2 rounded-full bg-[#d76642] px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-[#fffaf2] shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-[#c45634] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#e8b78f] focus:ring-offset-2 focus:ring-offset-[#173d36] sm:inline-flex">
                <span>Eksplorasi</span>
                <span class="flex size-5 items-center justify-center rounded-full bg-black/15">
                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </span>
            </a>

            <details class="relative lg:hidden">
                <summary class="grid size-10 cursor-pointer list-none place-items-center rounded-xl border border-white/20 bg-white/5 text-[#fffaf2] transition hover:border-[#e8b78f] hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-[#e8b78f]" aria-label="Buka menu navigasi">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" x2="20" y1="12" y2="12"/>
                        <line x1="4" x2="20" y1="6" y2="6"/>
                        <line x1="4" x2="20" y1="18" y2="18"/>
                    </svg>
                </summary>
                <nav class="absolute right-0 top-12 z-50 flex min-w-60 flex-col gap-1.5 rounded-2xl border border-[#173d36]/15 bg-[#fffaf2] p-3 text-sm font-medium text-[#173d36] shadow-2xl" aria-label="Navigasi mobile">
                    <div class="border-b border-[#173d36]/10 px-3 py-2 text-xs font-bold uppercase tracking-wider text-[#a34b34]">Navigasi Utama</div>
                    <a href="{{ route('public.home') }}" class="rounded-xl px-3.5 py-2.5 transition hover:bg-[#f5efe5] hover:text-[#d76642]">Beranda</a>
                    <a href="{{ route('public.cultures.index') }}" class="rounded-xl px-3.5 py-2.5 transition hover:bg-[#f5efe5] hover:text-[#d76642]">Budaya Tradisi</a>
                    <a href="{{ route('public.destinations.index') }}" class="rounded-xl px-3.5 py-2.5 transition hover:bg-[#f5efe5] hover:text-[#d76642]">Destinasi Wisata</a>
                    <a href="{{ route('public.culinary.index') }}" class="rounded-xl px-3.5 py-2.5 transition hover:bg-[#f5efe5] hover:text-[#d76642]">Kuliner Khas</a>
                    <a href="{{ route('public.articles.agenda') }}" class="rounded-xl px-3.5 py-2.5 transition hover:bg-[#f5efe5] hover:text-[#d76642]">Agenda & Event</a>
                    <a href="{{ route('public.about') }}" class="rounded-xl px-3.5 py-2.5 transition hover:bg-[#f5efe5] hover:text-[#d76642]">Tentang Cirebon</a>
                </nav>
            </details>
        </div>
    </div>
</header>
