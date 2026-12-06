@include('admin.partials.maps-autofill', ['type' => 'destination'])

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $destination->title ?? '') }}" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Slug (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $destination->slug ?? '') }}" placeholder="Otomatis dari judul jika kosong" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Kategori</label>
        <select id="category_id" name="category_id" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="">Pilih Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $destination->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="region" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Wilayah</label>
        <select id="region" name="region" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="">Pilih Wilayah</option>
            <option value="Kota Cirebon" @selected(old('region', $destination->region ?? '') === 'Kota Cirebon')>Kota Cirebon</option>
            <option value="Kabupaten Cirebon" @selected(old('region', $destination->region ?? '') === 'Kabupaten Cirebon')>Kabupaten Cirebon</option>
        </select>
    </div>

    <div>
        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Status</label>
        <select id="status" name="status" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="draft" @selected(old('status', $destination->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $destination->status ?? '') === 'published')>Published</option>
        </select>
    </div>

    <div>
        <label for="image" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Foto Utama</label>
        <input id="image" name="image" type="file" accept="image/*" class="mt-2 block w-full text-sm text-[#4b665f] file:mr-4 file:rounded-xl file:border-0 file:bg-[#173d36] file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-[#d76642]">
        <p class="mt-1 text-[11px] text-[#5a7870]">Format JPG/PNG/WebP maks 5MB.</p>
        @php
            $currentMainImage = ! empty($destination?->image)
                ? (str_starts_with($destination->image, '/') || str_starts_with($destination->image, 'http') ? $destination->image : asset('storage/' . $destination->image))
                : null;
        @endphp
        <div id="main-image-preview-wrap" class="mt-2.5 {{ $currentMainImage ? '' : 'hidden' }}">
            <img id="main-image-preview" src="{{ $currentMainImage ?? '' }}" alt="Preview Foto Utama" class="h-28 w-44 rounded-xl border border-[#173d36]/15 object-cover shadow-xs">
        </div>
        <script>
            document.getElementById('image')?.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                const wrap = document.getElementById('main-image-preview-wrap');
                const img = document.getElementById('main-image-preview');
                if (file && wrap && img) {
                    img.src = URL.createObjectURL(file);
                    wrap.classList.remove('hidden');
                }
            });
        </script>
    </div>

    <div class="sm:col-span-2 rounded-2xl border border-[#173d36]/15 bg-[#f5efe5]/50 p-4">
        <label for="gallery_images" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">
            Galeri Foto Tambahan (Maksimal 12 Foto)
        </label>
        <input id="gallery_images" name="gallery_images[]" type="file" accept="image/*" multiple class="mt-2 block w-full text-sm text-[#4b665f] file:mr-4 file:rounded-xl file:border-0 file:bg-[#173d36] file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-[#d76642]">
        <p class="mt-1.5 text-[11px] text-[#5a7870]">
            Jika lebih dari 1 foto, halaman detail wisata otomatis menampilkan <strong>Slider</strong> di atas dan <strong>Galeri</strong> di bawah.
        </p>

        @if (! empty($destination?->images) && $destination->images->isNotEmpty())
            <div id="gallery-delete-inputs"></div>
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($destination->images as $galleryImage)
                    @php
                        $galleryThumbUrl = str_starts_with($galleryImage->image_path, '/') || str_starts_with($galleryImage->image_path, 'http')
                            ? $galleryImage->image_path
                            : asset('storage/' . $galleryImage->image_path);
                    @endphp
                    <div class="group relative overflow-hidden rounded-xl border border-[#173d36]/15 bg-white p-1.5" data-gallery-card="{{ $galleryImage->id }}">
                        <img src="{{ $galleryThumbUrl }}" alt="Galeri {{ $destination->title }}" class="aspect-[4/3] w-full rounded-lg object-cover" loading="lazy">
                        <button
                            type="button"
                            aria-label="Hapus foto galeri"
                            onclick="(() => { const c = this.closest('[data-gallery-card]'); const box = document.getElementById('gallery-delete-inputs'); const inp = document.createElement('input'); inp.type = 'hidden'; inp.name = 'delete_gallery_ids[]'; inp.value = '{{ $galleryImage->id }}'; box.appendChild(inp); c.remove(); })()"
                            class="absolute top-2.5 right-2.5 flex size-7 items-center justify-center rounded-full bg-red-600/90 text-white shadow-sm transition hover:bg-red-700"
                        >
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        </button>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="sm:col-span-2">
        <label for="excerpt" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Ringkasan (Excerpt)</label>
        <textarea id="excerpt" name="excerpt" rows="2" class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('excerpt', $destination->excerpt ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Deskripsi Lengkap</label>
        <textarea id="description" name="description" rows="5" required class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('description', $destination->description ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="address" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Alamat</label>
        <textarea id="address" name="address" rows="2" class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('address', $destination->address ?? '') }}</textarea>
    </div>

    <div>
        <label for="opening_hours" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Jam Operasional</label>
        <input id="opening_hours" name="opening_hours" type="text" placeholder="Contoh: Setiap hari, 09.00 - 17.00 WIB" value="{{ old('opening_hours', $destination->opening_hours ?? '') }}" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
        <p class="mt-1 text-[11px] text-[#5a7870]">Isi hari dan jam buka lokasi, misal: <span class="font-medium">Senin - Minggu, 08.00 - 17.00 WIB</span> atau <span class="font-medium">Buka 24 Jam</span>.</p>
    </div>

    <div>
        <label for="ticket_info" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Informasi Tiket</label>
        <input id="ticket_info" name="ticket_info" type="text" placeholder="Contoh: Rp 15.000 / orang (Gratis untuk anak-anak)" value="{{ old('ticket_info', $destination->ticket_info ?? '') }}" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
        <p class="mt-1 text-[11px] text-[#5a7870]">Tuliskan tarif masuk atau keterangan gratis, misal: <span class="font-medium">Gratis</span> atau <span class="font-medium">Rp 10.000 - Rp 20.000</span>.</p>
    </div>

    <div class="sm:col-span-2">
        <label for="facilities-input" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Fasilitas</label>
        <input id="facilities" name="facilities" type="hidden" value="{{ old('facilities', $destination->facilities ?? '') }}">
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

    <div>
        <label for="latitude" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Latitude (opsional)</label>
        <input id="latitude" name="latitude" type="text" value="{{ old('latitude', $destination->latitude ?? '') }}" placeholder="-6.7263..." class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="longitude" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Longitude (opsional)</label>
        <input id="longitude" name="longitude" type="text" value="{{ old('longitude', $destination->longitude ?? '') }}" placeholder="108.5709..." class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>
</div>

<div class="mt-6 flex items-center gap-3 border-t border-[#173d36]/10 pt-6">
    <button type="submit" class="rounded-xl bg-[#d76642] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#c45634]">Simpan</button>
    <a href="{{ route('admin.destinations.index') }}" class="rounded-xl border border-[#173d36]/15 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#173d36] hover:border-[#d76642]">Batal</a>
</div>
