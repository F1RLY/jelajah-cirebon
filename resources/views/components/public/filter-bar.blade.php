@props([
    'placeholder' => 'Cari budaya, tradisi, atau kesenian...',
    'categories' => null,
    'showRegion' => true,
    'action' => null,
    'target' => 'hasil-pencarian',
])

@php
    $hasActiveFilter = filled(request('search')) || filled(request('category')) || filled(request('region'));
@endphp

<form method="GET" action="{{ ($action ?? url()->current()) . '#' . $target }}" class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-3 shadow-md shadow-[#173d36]/5 sm:p-4">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <!-- Input Search dengan Icon -->
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#5a7870]">
                <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
            </span>
            <label class="sr-only" for="search">{{ $placeholder }}</label>
            <input id="search" name="search" type="search" value="{{ request('search') }}" placeholder="{{ $placeholder }}" class="min-h-12 w-full rounded-xl border border-[#173d36]/10 bg-[#f5efe5] pl-11 pr-4 text-sm text-[#173d36] outline-none transition placeholder:text-[#5a7870]/70 focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20">
        </div>

        @if ($categories !== null)
            <!-- Filter Select Kategori -->
            <div class="relative">
                <label class="sr-only" for="category">Pilih kategori</label>
                <select id="category" name="category" class="min-h-12 w-full cursor-pointer appearance-none rounded-xl border border-[#173d36]/10 bg-[#f5efe5] pl-4 pr-10 text-sm font-semibold text-[#173d36] outline-none transition focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20 sm:w-auto">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#5a7870]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </span>
            </div>
        @endif

        @if ($showRegion)
            <!-- Filter Wilayah -->
            <div class="relative">
                <label class="sr-only" for="region">Pilih Wilayah</label>
                <select id="region" name="region" class="min-h-12 w-full cursor-pointer appearance-none rounded-xl border border-[#173d36]/10 bg-[#f5efe5] pl-4 pr-10 text-sm font-semibold text-[#173d36] outline-none transition focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20 sm:w-auto">
                    <option value="">Semua Wilayah</option>
                    <option value="Kota Cirebon" @selected(request('region') === 'Kota Cirebon')>Kota Cirebon</option>
                    <option value="Kabupaten Cirebon" @selected(request('region') === 'Kabupaten Cirebon')>Kabupaten Cirebon</option>
                </select>
                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#5a7870]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </span>
            </div>
        @endif

        <!-- Button Cari -->
        <div class="flex items-center gap-2">
            <button type="submit" class="inline-flex min-h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-[#d76642] px-6 text-sm font-bold text-[#fffaf2] shadow-sm transition hover:bg-[#c45634] hover:shadow focus:outline-none focus:ring-2 focus:ring-[#173d36] sm:flex-initial">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>
                <span>Cari</span>
            </button>
            @if ($hasActiveFilter)
                <a href="{{ ($action ?? url()->current()) . '#' . $target }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-[#173d36]/15 px-4 text-sm font-semibold text-[#173d36] transition hover:border-[#d76642] hover:text-[#d76642]">
                    Reset
                </a>
            @endif
        </div>
    </div>
</form>
