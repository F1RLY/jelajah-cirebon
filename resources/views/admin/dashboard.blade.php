@extends('layouts.admin')

@section('title', 'Dashboard Admin — Jelajah Cirebon')
@section('page_title', 'Dashboard')

@section('content')
    <div class="space-y-8">
        <!-- Welcome Banner -->
        <div class="rounded-2xl border border-[#173d36]/10 bg-gradient-to-r from-[#173d36] to-[#24574d] p-6 text-[#fffaf2] shadow-md sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#e8b78f]">Ringkasan Konten</p>
            <h2 class="mt-2 font-serif text-2xl font-bold sm:text-3xl">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="mt-2 max-w-2xl text-sm text-[#fffaf2]/80">
                Pantau seluruh data budaya, destinasi wisata, kuliner, berita, dan agenda Jelajah Cirebon dari satu tempat.
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($stats as $stat)
                <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#5a7870]">{{ $stat['label'] }}</p>
                        @if ($stat['route'])
                            <a href="{{ $stat['route'] }}" class="text-xs font-semibold text-[#d76642] hover:text-[#a34b34]">
                                Kelola &rarr;
                            </a>
                        @endif
                    </div>
                    <p class="mt-3 font-serif text-4xl font-bold text-[#173d36]">{{ $stat['total'] }}</p>
                    @if ($stat['published'] !== null)
                        <p class="mt-2 text-xs text-[#4b665f]">
                            <span class="font-semibold text-[#173d36]">{{ $stat['published'] }}</span> terbit &middot;
                            <span class="font-semibold text-[#a34b34]">{{ $stat['total'] - $stat['published'] }}</span> draf
                        </p>
                    @else
                        <p class="mt-2 text-xs text-[#4b665f]">Total kategori aktif</p>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Recent Items Grid -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Recent Articles -->
            <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-[#173d36]/10 pb-4">
                    <h3 class="font-serif text-xl font-bold text-[#173d36]">Berita Terbaru</h3>
                    <a href="{{ route('public.articles.index') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-[#d76642] hover:text-[#a34b34]">
                        Lihat Semua
                    </a>
                </div>
                <div class="mt-4 divide-y divide-[#173d36]/10">
                    @forelse ($recentArticles as $article)
                        <div class="flex items-center justify-between gap-4 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#173d36]">{{ $article->title }}</p>
                                <p class="mt-0.5 text-xs text-[#5a7870]">
                                    {{ $article->published_at?->translatedFormat('d M Y') ?? 'Belum dijadwalkan' }}
                                </p>
                            </div>
                            <span @class([
                                'shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider',
                                'bg-[#173d36]/10 text-[#173d36]' => $article->status === 'published',
                                'bg-[#d76642]/15 text-[#a34b34]' => $article->status !== 'published',
                            ])>
                                {{ $article->status }}
                            </span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-[#5a7870]">Belum ada berita.</p>
                    @endforelse
                </div>
            </div>

            <!-- Upcoming Events -->
            <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-[#173d36]/10 pb-4">
                    <h3 class="font-serif text-xl font-bold text-[#173d36]">Agenda Terdekat</h3>
                    <a href="{{ route('public.articles.agenda') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-[#d76642] hover:text-[#a34b34]">
                        Lihat Semua
                    </a>
                </div>
                <div class="mt-4 divide-y divide-[#173d36]/10">
                    @forelse ($upcomingEvents as $event)
                        <div class="flex items-center justify-between gap-4 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#173d36]">{{ $event->title }}</p>
                                <p class="mt-0.5 text-xs text-[#5a7870]">
                                    {{ $event->event_date->translatedFormat('d M Y') }}
                                    @if ($event->location)
                                        &middot; {{ $event->location }}
                                    @endif
                                </p>
                            </div>
                            <span @class([
                                'shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider',
                                'bg-[#173d36]/10 text-[#173d36]' => $event->status === 'published',
                                'bg-[#d76642]/15 text-[#a34b34]' => $event->status !== 'published',
                            ])>
                                {{ $event->status }}
                            </span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-[#5a7870]">Belum ada agenda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
