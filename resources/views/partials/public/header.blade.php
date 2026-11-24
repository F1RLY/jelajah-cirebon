<header class="sticky top-0 z-20 border-b border-[#173d36]/10 bg-[#f5efe5]/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-5 sm:px-8 lg:px-10">
        <a href="#atas" class="group flex shrink-0 items-center gap-3" aria-label="Jelajah Cirebon, kembali ke beranda">
            <span class="grid size-10 place-items-center rounded-full bg-[#d76642] text-lg font-bold text-[#fffaf2] transition-transform duration-200 group-hover:-rotate-6" aria-hidden="true">J</span>
            <span>
                <span class="block font-serif text-xl font-semibold leading-none tracking-tight text-[#173d36]">Jelajah</span>
                <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.28em] text-[#a34b34]">Cirebon</span>
            </span>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-bold text-[#315b53] lg:flex" aria-label="Navigasi utama">
            <a href="{{ route('public.about') }}" class="transition-colors hover:text-[#d76642]">Tentang Cirebon</a>
            <a href="{{ route('public.cultures.index') }}" class="transition-colors hover:text-[#d76642]">Budaya</a>
            <a href="{{ route('public.destinations.index') }}" class="transition-colors hover:text-[#d76642]">Wisata</a>
            <a href="{{ route('public.culinary.index') }}" class="transition-colors hover:text-[#d76642]">Kuliner</a>
            <a href="{{ route('public.articles.agenda') }}" class="transition-colors hover:text-[#d76642]">Agenda</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('public.destinations.index') }}" class="hidden rounded-full bg-[#173d36] px-5 py-3 text-sm font-semibold text-[#fffaf2] transition hover:-translate-y-0.5 hover:bg-[#24574d] focus:outline-none focus:ring-2 focus:ring-[#d76642] focus:ring-offset-2 focus:ring-offset-[#f5efe5] sm:inline-flex">
                Mulai menjelajah
            </a>
            <details class="relative lg:hidden">
                <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-full border border-[#173d36]/15 text-[#173d36] transition hover:border-[#d76642] hover:text-[#d76642] focus:outline-none focus:ring-2 focus:ring-[#d76642]" aria-label="Buka menu navigasi">
                    <span class="text-xl leading-none" aria-hidden="true">☰</span>
                </summary>
                <nav class="absolute right-0 top-14 flex min-w-56 flex-col gap-1 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-3 text-sm font-medium text-[#315b53] shadow-xl" aria-label="Navigasi mobile">
                    <a href="{{ route('public.about') }}" class="rounded-xl px-4 py-3 hover:bg-[#f5efe5] hover:text-[#d76642]">Tentang Cirebon</a>
                    <a href="{{ route('public.cultures.index') }}" class="rounded-xl px-4 py-3 hover:bg-[#f5efe5] hover:text-[#d76642]">Budaya</a>
                    <a href="{{ route('public.destinations.index') }}" class="rounded-xl px-4 py-3 hover:bg-[#f5efe5] hover:text-[#d76642]">Wisata</a>
                    <a href="{{ route('public.culinary.index') }}" class="rounded-xl px-4 py-3 hover:bg-[#f5efe5] hover:text-[#d76642]">Kuliner</a>
                    <a href="{{ route('public.articles.agenda') }}" class="rounded-xl px-4 py-3 hover:bg-[#f5efe5] hover:text-[#d76642]">Agenda</a>
                </nav>
            </details>
        </div>
    </div>
</header>
