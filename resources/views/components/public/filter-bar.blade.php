@props(['placeholder' => 'Cari informasi Cirebon...'])

<div class="flex flex-col gap-3 rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] p-3 sm:flex-row">
    <label class="sr-only" for="search">{{ $placeholder }}</label>
    <input id="search" type="search" placeholder="{{ $placeholder }}" class="min-h-12 flex-1 rounded-xl border border-[#173d36]/10 bg-[#f5efe5] px-4 text-sm text-[#173d36] outline-none placeholder:text-[#4b665f]/70 focus:border-[#d76642] focus:ring-2 focus:ring-[#d76642]/20">
    <label class="sr-only" for="category">Pilih kategori</label>
    <select id="category" class="min-h-12 rounded-xl border border-[#173d36]/10 bg-[#f5efe5] px-4 text-sm font-semibold text-[#173d36] outline-none focus:border-[#d76642] focus:ring-2 focus:ring-[#d76642]/20">
        <option>Semua kategori</option>
        <option>Sejarah</option>
        <option>Kesenian</option>
        <option>Wisata religi</option>
        <option>Kuliner</option>
    </select>
    <button type="button" class="min-h-12 rounded-xl bg-[#d76642] px-6 text-sm font-bold text-[#fffaf2] transition hover:bg-[#bd5738]">Cari</button>
</div>
