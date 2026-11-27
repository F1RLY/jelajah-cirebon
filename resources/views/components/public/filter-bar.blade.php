@props(['placeholder' => 'Cari budaya, tradisi, atau kesenian...'])

<div class="rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-3 shadow-md shadow-[#173d36]/5 sm:p-4">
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
            <input id="search" type="search" placeholder="{{ $placeholder }}" class="min-h-12 w-full rounded-xl border border-[#173d36]/10 bg-[#f5efe5] pl-11 pr-4 text-sm text-[#173d36] outline-none transition placeholder:text-[#5a7870]/70 focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20">
        </div>

        <!-- Filter Select Kategori -->
        <div class="relative">
            <label class="sr-only" for="category">Pilih kategori</label>
            <select id="category" class="min-h-12 w-full cursor-pointer appearance-none rounded-xl border border-[#173d36]/10 bg-[#f5efe5] pl-4 pr-10 text-sm font-semibold text-[#173d36] outline-none transition focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20 sm:w-auto">
                <option value="">Semua Ragam Budaya</option>
                <option value="kerajinan">Kerajinan & Kriya</option>
                <option value="kesenian">Kesenian & Tari</option>
                <option value="sejarah">Keraton & Sejarah</option>
                <option value="upacara">Upacara & Tradisi Adat</option>
            </select>
            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#5a7870]">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
            </span>
        </div>

        <!-- Filter Wilayah -->
        <div class="relative">
            <label class="sr-only" for="region">Pilih Wilayah</label>
            <select id="region" class="min-h-12 w-full cursor-pointer appearance-none rounded-xl border border-[#173d36]/10 bg-[#f5efe5] pl-4 pr-10 text-sm font-semibold text-[#173d36] outline-none transition focus:border-[#d76642] focus:bg-white focus:ring-2 focus:ring-[#d76642]/20 sm:w-auto">
                <option value="">Semua Wilayah</option>
                <option value="kota">Kota Cirebon</option>
                <option value="kabupaten">Kabupaten Cirebon</option>
            </select>
            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#5a7870]">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
            </span>
        </div>

        <!-- Button Cari -->
        <button type="button" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-[#d76642] px-6 text-sm font-bold text-[#fffaf2] shadow-sm transition hover:bg-[#c45634] hover:shadow focus:outline-none focus:ring-2 focus:ring-[#173d36]">
            <span>Filter</span>
        </button>
    </div>
</div>
