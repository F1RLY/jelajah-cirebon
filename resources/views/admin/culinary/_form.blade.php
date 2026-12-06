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

    <div class="sm:col-span-2">
        <label for="address" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Alamat</label>
        <textarea id="address" name="address" rows="2" placeholder="Contoh: Jl. Kesambi No. 12, Kota Cirebon" class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('address', $culinary->address ?? '') }}</textarea>
    </div>

    <div>
        <label for="latitude" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Latitude (Opsional)</label>
        <input id="latitude" name="latitude" type="number" step="any" value="{{ old('latitude', $culinary->latitude ?? '') }}" placeholder="Contoh: -6.7261" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="longitude" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Longitude (Opsional)</label>
        <input id="longitude" name="longitude" type="number" step="any" value="{{ old('longitude', $culinary->longitude ?? '') }}" placeholder="Contoh: 108.5709" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="opening_hours" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Jam Operasional</label>
        <input id="opening_hours" name="opening_hours" type="text" placeholder="Contoh: Setiap hari, 08.00 - 21.00 WIB" value="{{ old('opening_hours', $culinary->opening_hours ?? '') }}" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
        <p class="mt-1 text-[11px] text-[#5a7870]">Isi hari dan jam buka warung/restoran, misal: <span class="font-medium">Senin - Minggu, 09.00 - 21.00 WIB</span>.</p>
    </div>

    <div>
        <label for="price_range" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Kisaran Harga</label>
        <input id="price_range" name="price_range" type="text" placeholder="Contoh: Rp 15.000 - Rp 35.000 / porsi" value="{{ old('price_range', $culinary->price_range ?? '') }}" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
        <p class="mt-1 text-[11px] text-[#5a7870]">Tuliskan kisaran harga menu, misal: <span class="font-medium">Rp 10.000 - Rp 25.000</span>.</p>
    </div>

    <div class="sm:col-span-2">
        <label for="facilities-input" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Fasilitas</label>
        <input id="facilities" name="facilities" type="hidden" value="{{ old('facilities', $culinary->facilities ?? '') }}">
        <div class="mt-2 rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-3">
            <div id="facilities-list" class="flex flex-wrap gap-2"></div>
            <div class="mt-2.5 flex gap-2">
                <input
                    id="facilities-input"
                    type="text"
                    placeholder="Contoh: Area Parkir"
                    class="min-h-10 flex-1 rounded-lg border border-[#173d36]/15 bg-white px-3 text-sm outline-none focus:border-[#d76642]"
                >
                <button
                    type="button"
                    id="facilities-add-btn"
                    class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-[#173d36] px-3.5 text-xs font-bold text-[#fffaf2] transition hover:bg-[#d76642]"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Tambah</span>
                </button>
            </div>
        </div>
        <p class="mt-1 text-[11px] text-[#5a7870]">Ketik nama fasilitas lalu klik <span class="font-medium">+ Tambah</span> atau tekan <span class="font-medium">Enter</span>.</p>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const hiddenInput = document.getElementById('facilities');
                const listEl = document.getElementById('facilities-list');
                const textInput = document.getElementById('facilities-input');
                const addBtn = document.getElementById('facilities-add-btn');
                if (!hiddenInput || !listEl || !textInput || !addBtn) return;

                let items = (hiddenInput.value || '')
                    .split(',')
                    .map((s) => s.trim())
                    .filter(Boolean);

                const render = () => {
                    hiddenInput.value = items.join(', ');
                    listEl.innerHTML = '';
                    items.forEach((item, index) => {
                        const chip = document.createElement('span');
                        chip.className = 'inline-flex items-center gap-1.5 rounded-full border border-[#173d36]/15 bg-white px-3 py-1 text-xs font-semibold text-[#173d36] shadow-xs';
                        chip.innerHTML = `<svg class="size-3.5 text-[#d76642]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg><span></span><button type="button" aria-label="Hapus fasilitas" class="ml-0.5 text-[#5a7870] hover:text-[#d76642]">&times;</button>`;
                        chip.querySelector('span').textContent = item;
                        chip.querySelector('button').addEventListener('click', () => {
                            items.splice(index, 1);
                            render();
                        });
                        listEl.appendChild(chip);
                    });
                };

                const addItem = () => {
                    const val = textInput.value.trim();
                    if (!val) return;
                    if (!items.includes(val)) {
                        items.push(val);
                        render();
                    }
                    textInput.value = '';
                    textInput.focus();
                };

                addBtn.addEventListener('click', addItem);
                textInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        addItem();
                    }
                });

                render();
            });
        </script>
    </div>
</div>

<div class="mt-6 flex items-center gap-3 border-t border-[#173d36]/10 pt-6">
    <button type="submit" class="rounded-xl bg-[#d76642] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#c45634]">Simpan</button>
    <a href="{{ route('admin.culinary.index') }}" class="rounded-xl border border-[#173d36]/15 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#173d36] hover:border-[#d76642]">Batal</a>
</div>
