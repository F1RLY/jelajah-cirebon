<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Nama Kategori</label>
        <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Slug (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug ?? '') }}" placeholder="Otomatis dari nama jika kosong" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="type" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Tipe Konten</label>
        <select id="type" name="type" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="culture" @selected(old('type', $category->type ?? '') === 'culture')>Budaya (culture)</option>
            <option value="destination" @selected(old('type', $category->type ?? '') === 'destination')>Destinasi (destination)</option>
            <option value="culinary" @selected(old('type', $category->type ?? '') === 'culinary')>Kuliner (culinary)</option>
        </select>
    </div>
</div>

<div class="mt-6 flex items-center gap-3 border-t border-[#173d36]/10 pt-6">
    <button type="submit" class="rounded-xl bg-[#d76642] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#c45634]">
        Simpan
    </button>
    <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-[#173d36]/15 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#173d36] hover:border-[#d76642]">
        Batal
    </a>
</div>
