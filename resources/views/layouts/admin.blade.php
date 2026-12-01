<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="{{ asset('images/icon.webp') }}" type="image/webp">
        <title>@yield('title', 'Admin — Jelajah Cirebon')</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f5efe5] text-[#173d36] antialiased selection:bg-[#d76642] selection:text-white">
        <div class="min-h-screen">
            <!-- Sidebar Fixed di Kiri -->
            <aside class="relative isolate flex flex-col justify-between overflow-hidden border-b border-[#e8b78f]/20 bg-gradient-to-b from-[#173d36] via-[#12302b] to-[#0a1d19] text-[#fffaf2] shadow-2xl md:fixed md:inset-y-0 md:left-0 md:z-30 md:w-[272px] md:border-b-0 md:border-r">
                <!-- Lapisan Corak CSS & SVG Megamendung -->
                <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
                    <div class="cirebon-batik-trim absolute inset-x-0 top-0 h-1.5 opacity-90"></div>
                    <div class="cirebon-sidebar-lattice absolute inset-0 opacity-80"></div>
                    <div class="absolute -left-16 top-20 size-56 rounded-full bg-[#d76642]/15 blur-3xl"></div>
                    <div class="absolute -right-16 bottom-24 size-64 rounded-full bg-[#e8b78f]/10 blur-3xl"></div>

                    <img src="{{ asset('images/hiasan1.webp') }}" alt="" class="absolute -right-24 -top-20 size-64 rotate-12 object-contain opacity-[0.14] mix-blend-screen">
                    <img src="{{ asset('images/hiasan1.webp') }}" alt="" class="absolute -bottom-24 -left-24 size-72 -rotate-12 object-contain opacity-[0.12] mix-blend-screen">

                    <div class="absolute inset-y-0 right-0 w-px bg-gradient-to-b from-transparent via-[#e8b78f]/30 to-transparent"></div>
                </div>

                <!-- Header Brand (Fixed di atas sidebar) -->
                <div class="relative z-10 shrink-0">
                    <div class="flex items-center justify-between px-6 pt-6 pb-5">
                        <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3.5">
                            <span class="relative flex size-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#e8b78f] to-[#d76642] p-0.5 shadow-lg shadow-black/25 transition-transform duration-300 group-hover:scale-105">
                                <span class="flex size-full items-center justify-center overflow-hidden rounded-full bg-[#fffaf2]">
                                    <img src="{{ asset('images/icon.webp') }}" alt="Logo Jelajah Cirebon" class="size-full object-cover">
                                </span>
                            </span>
                            <div>
                                <p class="font-serif text-lg font-bold tracking-tight text-[#fffaf2] leading-none">Jelajah Cirebon</p>
                                <span class="mt-1.5 inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.24em] text-[#e8b78f]">
                                    <span class="size-1.5 rotate-45 bg-[#d76642]"></span>
                                    Panel Admin
                                </span>
                            </div>
                        </a>

                        <form method="POST" action="{{ route('admin.logout') }}" class="md:hidden">
                            @csrf
                            <button type="submit" class="rounded-xl border border-[#e8b78f]/30 bg-white/5 px-3 py-1.5 text-xs font-bold text-[#fffaf2] transition hover:border-[#d76642] hover:bg-[#d76642]">
                                Sign Out
                            </button>
                        </form>
                    </div>

                    <div class="mx-6 flex items-center gap-2" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#e8b78f]/30"></span>
                        <span class="size-1.5 rotate-45 border border-[#e8b78f]/60 bg-[#d76642]"></span>
                        <span class="size-1 rotate-45 bg-[#e8b78f]/60"></span>
                        <span class="size-1.5 rotate-45 border border-[#e8b78f]/60 bg-[#d76642]"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#e8b78f]/30"></span>
                    </div>
                </div>

                <!-- Navigasi (Hanya area menu ini yang bisa scroll internal jika item banyak) -->
                <div id="admin-sidebar-scroll" class="relative z-10 flex-1 overflow-y-auto px-4 py-5">
                    <p class="mb-2.5 px-3 text-[10px] font-bold uppercase tracking-[0.26em] text-[#e8b78f]/70">
                        Navigasi Utama
                    </p>

                    <nav class="flex flex-wrap gap-1.5 md:flex-col">
                        @php
                            $linkBase = 'group relative flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-all duration-200';
                            $activeStyle = 'bg-gradient-to-r from-[#d76642] to-[#c45634] text-white shadow-lg shadow-[#d76642]/25 ring-1 ring-[#e8b78f]/30';
                            $idleStyle = 'text-[#fffaf2]/80 hover:translate-x-0.5 hover:bg-white/[0.07] hover:text-white';
                        @endphp

                        <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) data-active="true" @endif class="{{ $linkBase }} {{ request()->routeIs('admin.dashboard') ? $activeStyle : $idleStyle }}">
                            @if (request()->routeIs('admin.dashboard'))
                                <span class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-[#e8b78f]"></span>
                            @endif
                            <svg class="size-4.5 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-[#e8b78f]/80 group-hover:text-[#e8b78f]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            <span>Dashboard</span>
                        </a>

                        <p class="mt-4 hidden px-3 text-[10px] font-bold uppercase tracking-[0.26em] text-[#e8b78f]/70 md:block">
                            Kelola Konten
                        </p>

                        <a href="{{ route('admin.categories.index') }}" @if (request()->routeIs('admin.categories.*')) data-active="true" @endif class="{{ $linkBase }} {{ request()->routeIs('admin.categories.*') ? $activeStyle : $idleStyle }}">
                            @if (request()->routeIs('admin.categories.*'))
                                <span class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-[#e8b78f]"></span>
                            @endif
                            <svg class="size-4.5 shrink-0 {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-[#e8b78f]/80 group-hover:text-[#e8b78f]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><path d="M7 7h.01"/></svg>
                            <span>Kategori</span>
                        </a>

                        <a href="{{ route('admin.cultures.index') }}" @if (request()->routeIs('admin.cultures.*')) data-active="true" @endif class="{{ $linkBase }} {{ request()->routeIs('admin.cultures.*') ? $activeStyle : $idleStyle }}">
                            @if (request()->routeIs('admin.cultures.*'))
                                <span class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-[#e8b78f]"></span>
                            @endif
                            <svg class="size-4.5 shrink-0 {{ request()->routeIs('admin.cultures.*') ? 'text-white' : 'text-[#e8b78f]/80 group-hover:text-[#e8b78f]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V9l7-5 7 5v12"/><path d="M9 21v-6a3 3 0 0 1 6 0v6"/></svg>
                            <span>Budaya</span>
                        </a>

                        <a href="{{ route('admin.destinations.index') }}" @if (request()->routeIs('admin.destinations.*')) data-active="true" @endif class="{{ $linkBase }} {{ request()->routeIs('admin.destinations.*') ? $activeStyle : $idleStyle }}">
                            @if (request()->routeIs('admin.destinations.*'))
                                <span class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-[#e8b78f]"></span>
                            @endif
                            <svg class="size-4.5 shrink-0 {{ request()->routeIs('admin.destinations.*') ? 'text-white' : 'text-[#e8b78f]/80 group-hover:text-[#e8b78f]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>Destinasi</span>
                        </a>

                        <a href="{{ route('admin.culinary.index') }}" @if (request()->routeIs('admin.culinary.*')) data-active="true" @endif class="{{ $linkBase }} {{ request()->routeIs('admin.culinary.*') ? $activeStyle : $idleStyle }}">
                            @if (request()->routeIs('admin.culinary.*'))
                                <span class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-[#e8b78f]"></span>
                            @endif
                            <svg class="size-4.5 shrink-0 {{ request()->routeIs('admin.culinary.*') ? 'text-white' : 'text-[#e8b78f]/80 group-hover:text-[#e8b78f]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v3"/><path d="M8 2v3"/><path d="M16 2v3"/><path d="M21 11a9 9 0 0 1-18 0v-1h18z"/><path d="M7 19h10"/></svg>
                            <span>Kuliner</span>
                        </a>

                        <a href="{{ route('admin.articles.index') }}" @if (request()->routeIs('admin.articles.*')) data-active="true" @endif class="{{ $linkBase }} {{ request()->routeIs('admin.articles.*') ? $activeStyle : $idleStyle }}">
                            @if (request()->routeIs('admin.articles.*'))
                                <span class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-[#e8b78f]"></span>
                            @endif
                            <svg class="size-4.5 shrink-0 {{ request()->routeIs('admin.articles.*') ? 'text-white' : 'text-[#e8b78f]/80 group-hover:text-[#e8b78f]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                            <span>Berita</span>
                        </a>

                        <a href="{{ route('admin.events.index') }}" @if (request()->routeIs('admin.events.*')) data-active="true" @endif class="{{ $linkBase }} {{ request()->routeIs('admin.events.*') ? $activeStyle : $idleStyle }}">
                            @if (request()->routeIs('admin.events.*'))
                                <span class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-[#e8b78f]"></span>
                            @endif
                            <svg class="size-4.5 shrink-0 {{ request()->routeIs('admin.events.*') ? 'text-white' : 'text-[#e8b78f]/80 group-hover:text-[#e8b78f]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                            <span>Agenda</span>
                        </a>

                        <div class="my-2 hidden border-t border-white/10 md:block"></div>

                        <a
                            href="{{ route('public.home') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-center justify-between gap-3 rounded-xl border border-[#e8b78f]/25 bg-white/[0.04] px-3.5 py-2.5 text-sm font-semibold text-[#e8b78f] transition hover:border-[#e8b78f]/60 hover:bg-white/10 hover:text-white"
                        >
                            <span>Lihat Situs Publik</span>
                            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" x2="21" y1="14" y2="3"/></svg>
                        </a>
                    </nav>
                </div>

                <!-- Sign Out di Sidebar Kiri Bawah (Fixed di bawah sidebar) -->
                <div class="relative z-10 hidden shrink-0 border-t border-[#e8b78f]/15 bg-[#091a17]/75 p-4 backdrop-blur-md md:block">
                    <div class="relative mb-3 flex items-center gap-3 overflow-hidden rounded-2xl border border-[#e8b78f]/20 bg-white/[0.05] px-3.5 py-3">
                        <span class="absolute top-1.5 right-1.5 size-1.5 rotate-45 bg-[#e8b78f]/40" aria-hidden="true"></span>
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#d76642] to-[#a34b34] font-serif text-sm font-bold text-white ring-2 ring-[#e8b78f]/40">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-[#fffaf2]">{{ auth()->user()->name }}</p>
                            <p class="truncate text-[11px] text-[#e8b78f]/85">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="group flex w-full items-center justify-center gap-2 rounded-xl border border-[#e8b78f]/25 bg-white/[0.04] px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-[#fffaf2] transition hover:border-[#d76642] hover:bg-gradient-to-r hover:from-[#d76642] hover:to-[#c45634] hover:text-white hover:shadow-lg hover:shadow-[#d76642]/20">
                            <svg class="size-4 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex min-h-screen min-w-0 flex-col md:pl-[272px]">
                <header class="sticky top-0 z-20 border-b border-[#173d36]/10 bg-[#fffaf2]/95 px-6 py-4 backdrop-blur">
                    <div class="flex items-center justify-between gap-4">
                        <h1 class="font-serif text-xl font-bold text-[#173d36]">@yield('page_title', 'Dashboard')</h1>

                        <div class="flex items-center gap-3">
                            <span class="rounded-full bg-[#173d36]/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#173d36]">
                                {{ auth()->user()->role }}
                            </span>
                        </div>
                    </div>
                </header>

                <main class="flex-1 p-6 lg:p-8">
                    @if (session('success'))
                        <div class="mb-6 rounded-xl border border-[#173d36]/20 bg-[#173d36]/10 px-4 py-3 text-sm font-medium text-[#173d36]">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-[#d76642]/30 bg-[#d76642]/10 px-4 py-3 text-sm text-[#a34b34]">
                            <p class="font-bold">Periksa kembali data yang diinput:</p>
                            <ul class="mt-1 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        <script>
            (() => {
                const sidebar = document.getElementById('admin-sidebar-scroll');
                if (!sidebar) {
                    return;
                }

                try {
                    const savedScroll = sessionStorage.getItem('admin-sidebar-scroll');
                    if (savedScroll !== null) {
                        sidebar.scrollTop = Number(savedScroll);
                    } else {
                        const activeLink = sidebar.querySelector('[data-active="true"]');
                        if (activeLink) {
                            activeLink.scrollIntoView({ block: 'nearest' });
                        }
                    }

                    sidebar.addEventListener('scroll', () => {
                        sessionStorage.setItem('admin-sidebar-scroll', String(sidebar.scrollTop));
                    }, { passive: true });
                } catch {
                    // Abaikan jika browser memblokir sessionStorage
                }
            })();
        </script>
    </body>
</html>
