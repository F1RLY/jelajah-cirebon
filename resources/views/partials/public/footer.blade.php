<footer class="bg-[#173d36] text-[#fffaf2]">
    <div class="mx-auto flex max-w-7xl flex-col gap-10 px-5 py-12 sm:px-8 lg:flex-row lg:items-end lg:justify-between lg:px-10">
        <div>
            <a href="#atas" class="font-serif text-3xl tracking-tight">Jelajah Cirebon</a>
            <p class="mt-3 max-w-sm text-sm leading-6 text-[#fffaf2]/65">Membawa cerita budaya dan pariwisata Cirebon lebih dekat dengan siapa saja.</p>
        </div>
        <div class="flex flex-wrap gap-x-6 gap-y-3 text-sm text-[#fffaf2]/75">
            <a href="{{ route('public.about') }}" class="transition hover:text-[#e8b78f]">Tentang Cirebon</a>
            <a href="{{ route('public.cultures.index') }}" class="transition hover:text-[#e8b78f]">Budaya</a>
            <a href="{{ route('public.destinations.index') }}" class="transition hover:text-[#e8b78f]">Wisata</a>
            <a href="{{ route('public.culinary.index') }}" class="transition hover:text-[#e8b78f]">Kuliner</a>
            <a href="{{ route('public.articles.agenda') }}" class="transition hover:text-[#e8b78f]">Agenda</a>
        </div>
    </div>
    <div class="border-t border-[#fffaf2]/10">
        <div class="mx-auto max-w-7xl px-5 py-5 text-xs text-[#fffaf2]/45 sm:px-8 lg:px-10">© {{ date('Y') }} Jelajah Cirebon · Dibuat untuk merawat cerita lokal.</div>
    </div>
</footer>
