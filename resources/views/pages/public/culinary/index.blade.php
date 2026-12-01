@extends('layouts.public')

@section('title', 'Kuliner Khas Cirebon — Jelajah Cirebon')

@section('content')
    <x-public.page-hero eyebrow="Rasa Lokal" title="Mengenal Cirebon lewat hidangan di atas meja." description="Temukan makanan dan minuman khas yang membuat perjalanan ke Cirebon terasa lengkap." image="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1000&q=85" />
    <section class="bg-[#f5efe5] py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <x-public.filter-bar placeholder="Cari kuliner khas Cirebon..." :categories="$categories" />

            @if ($culinaries->isNotEmpty())
                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($culinaries as $culinary)
                        <x-public.content-card
                            :title="$culinary->title"
                            :category="$culinary->category?->name ?? 'Kuliner'"
                            :meta="$culinary->region"
                            :description="$culinary->excerpt ?: str($culinary->description)->limit(140)"
                            :image="$culinary->image"
                            fallback-image="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=85"
                        />
                    @endforeach
                </div>

                @if ($culinaries->hasPages())
                    <div class="mt-12">
                        {{ $culinaries->links() }}
                    </div>
                @endif
            @else
                <div class="mt-12 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-12 text-center">
                    <p class="font-serif text-2xl font-bold text-[#173d36]">Belum ada kuliner ditemukan</p>
                    <p class="mt-2 text-sm text-[#4b665f]">Coba ubah kata kunci atau filter kategori/wilayah.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
