@extends('layouts.public')

@section('title', 'Agenda Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero eyebrow="Agenda Cirebon" title="Temukan kegiatan yang sedang berlangsung." description="Catat festival, pertunjukan, pameran, dan kegiatan budaya yang bisa kamu kunjungi di Cirebon." image="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1000&q=85" />
    <section class="bg-[#f5efe5] py-20 sm:py-28">
        <div class="mx-auto max-w-5xl px-5 sm:px-8 lg:px-10">
            @if ($events->isNotEmpty())
                <div class="divide-y divide-[#173d36]/10 border-y border-[#173d36]/10">
                    @foreach ($events as $event)
                        <div class="group grid gap-4 py-8 transition sm:grid-cols-[200px_1fr] sm:items-start">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">
                                    {{ $event->event_date->translatedFormat('d M Y') }}
                                </p>
                                <p class="mt-2 text-sm text-[#4b665f]">
                                    {{ $event->location ?: ($event->region ?: 'Cirebon') }}
                                </p>
                            </div>
                            <div>
                                <h2 class="font-serif text-3xl text-[#173d36]">{{ $event->title }}</h2>
                                <p class="mt-2 text-sm leading-6 text-[#4b665f]">{{ $event->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($events->hasPages())
                    <div class="mt-10">
                        {{ $events->links() }}
                    </div>
                @endif
            @else
                <div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-12 text-center">
                    <p class="font-serif text-2xl font-bold text-[#173d36]">Belum ada agenda terjadwal</p>
                    <p class="mt-2 text-sm text-[#4b665f]">Agenda dan perayaan budaya Cirebon akan muncul di sini.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
