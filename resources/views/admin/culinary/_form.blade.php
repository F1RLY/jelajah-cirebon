@include('admin.partials.maps-autofill', ['type' => 'culinary'])

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $culinary->title ?? '') }}" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Slug (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $culinary->slug ?? '') }}" placeholder="Otomatis dari judul jika kosong" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Kategori</label>
        <select id="category_id" name="category_id" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="">Pilih Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $culinary->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="region" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Wilayah</label>
        <select id="region" name="region" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="">Pilih Wilayah</option>
            <option value="Kota Cirebon" @selected(old('region', $culinary->region ?? '') === 'Kota Cirebon')>Kota Cirebon</option>
            <option value="Kabupaten Cirebon" @selected(old('region', $culinary->region ?? '') === 'Kabupaten Cirebon')>Kabupaten Cirebon</option>
        </select>
    </div>

    <div>
        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Status</label>
        <select id="status" name="status" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="draft" @selected(old('status', $culinary->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $culinary->status ?? '') === 'published')>Published</option>
        </select>
    </div>

    <div>
        <label for="image" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Gambar (Otomatis WebP)</label>
        <input id="image" name="image" type="file" accept="image/*" class="mt-2 block w-full text-sm text-[#4b665f] file:mr-4 file:rounded-xl file:border-0 file:bg-[#173d36] file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-[#d76642]">
        <p class="mt-1 text-[11px] text-[#5a7870]">Format JPG/PNG/WebP maks 5MB, otomatis dikompresi ke WebP.</p>
        @if (! empty($culinary?->image))
            <p class="mt-1 text-xs text-[#5a7870]">Saat ini: {{ $culinary->image }}</p>
        @endif
    </div>

    <div class="sm:col-span-2">
        <label for="excerpt" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Ringkasan (Excerpt)</label>
        <textarea id="excerpt" name="excerpt" rows="2" class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('excerpt', $culinary->excerpt ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Deskripsi Lengkap</label>
        <textarea id="description" name="description" rows="6" required class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('description', $culinary->description ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex items-center gap-3 border-t border-[#173d36]/10 pt-6">
    <button type="submit" class="rounded-xl bg-[#d76642] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#c45634]">Simpan</button>
    <a href="{{ route('admin.culinary.index') }}" class="rounded-xl border border-[#173d36]/15 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#173d36] hover:border-[#d76642]">Batal</a>
</div>
